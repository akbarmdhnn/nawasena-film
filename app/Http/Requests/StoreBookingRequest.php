<?php

namespace App\Http\Requests;

use App\Exceptions\SlotUnavailableException;
use App\Models\Package;
use App\Services\AvailabilityService;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phone = preg_replace('/\D/', '', (string) $this->input('customer_phone'));

        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        } elseif (str_starts_with($phone, '8')) {
            $phone = '62'.$phone;
        }

        $this->merge([
            'customer_phone' => $phone,
            'start_time'     => substr((string) $this->input('start_time'), 0, 5),
        ]);
    }

    public function rules(): array
    {
        $today = CarbonImmutable::now(config('booking.timezone'))->toDateString();
        $turnstileRequired = filled(config('services.turnstile.secret_key'));

        return [
            'package_id'     => ['required', Rule::exists('packages', 'id')->where('is_active', true)],
            'event_date'     => ['required', 'date_format:Y-m-d', 'after_or_equal:'.$today],
            'start_time'     => ['required', 'date_format:H:i'],
            'customer_name'  => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'regex:/^62\d{8,13}$/'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'location'       => ['nullable', 'string', 'max:255'],
            'notes'          => ['nullable', 'string', 'max:1000'],
            'payment_proof'  => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
            'payment_amount' => ['nullable', 'numeric', 'min:0'],
            'bank_name'      => ['nullable', 'string', 'max:50'],
            'account_name'   => ['nullable', 'string', 'max:100'],
            'cf-turnstile-response' => $turnstileRequired ? ['required', 'string'] : ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'package_id.required'     => 'Silakan pilih paket.',
            'package_id.exists'       => 'Paket tidak tersedia.',
            'event_date.required'     => 'Tanggal acara wajib diisi.',
            'event_date.after_or_equal' => 'Tanggal acara tidak boleh di masa lalu.',
            'start_time.required'     => 'Silakan pilih jam mulai.',
            'customer_name.required'  => 'Nama lengkap wajib diisi.',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'customer_phone.regex'    => 'Format nomor WhatsApp tidak valid (contoh: 08123456789).',
            'payment_proof.required'  => 'Bukti pembayaran wajib diunggah.',
            'payment_proof.mimes'     => 'Bukti pembayaran harus berformat JPG, PNG, WEBP, atau PDF.',
            'payment_proof.max'       => 'Ukuran bukti pembayaran maksimal 4 MB.',
            'cf-turnstile-response.required' => 'Harap selesaikan verifikasi keamanan terlebih dahulu.',
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_name' => 'nama', 'customer_phone' => 'nomor WhatsApp',
            'event_date' => 'tanggal', 'start_time' => 'jam mulai', 'payment_proof' => 'bukti pembayaran',
        ];
    }

    /** Pre-check ramah (tanpa lock); validasi final tetap di runLocked() pada controller. */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $secret = config('services.turnstile.secret_key');
            if (filled($secret)) {
                $token = (string) $this->input('cf-turnstile-response');

                try {
                    $verify = Http::asForm()
                        ->timeout(10)
                        ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                            'secret'   => $secret,
                            'response' => $token,
                            'remoteip' => $this->ip(),
                        ]);

                    if (! $verify->successful() || ! $verify->json('success')) {
                        $validator->errors()->add('cf-turnstile-response', 'Verifikasi keamanan gagal, silakan coba lagi.');
                        return;
                    }
                } catch (\Throwable) {
                    $validator->errors()->add('cf-turnstile-response', 'Gagal memverifikasi keamanan, silakan coba lagi.');
                    return;
                }
            }

            $package = Package::find($this->input('package_id'));

            try {
                app(AvailabilityService::class)->assertAvailable(
                    $this->input('event_date'),
                    $this->input('start_time'),
                    $package->duration_hours
                );
            } catch (SlotUnavailableException $e) {
                $validator->errors()->add('start_time', $e->getMessage());
            }
        }];
    }
}