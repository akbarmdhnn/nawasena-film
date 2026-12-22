<?php

namespace App\Http\Requests\Admin;

use App\Services\AvailabilityService;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreScheduleBlockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('mode') === 'full') {
            $this->merge(['start_time' => null, 'end_time' => null]);

            return;
        }

        $this->merge([
            'start_time' => $this->filled('start_time') ? substr((string) $this->input('start_time'), 0, 5) : null,
            'end_time'   => $this->filled('end_time') ? substr((string) $this->input('end_time'), 0, 5) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'block_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'mode'       => ['required', Rule::in(['full', 'range'])],
            'start_time' => ['required_if:mode,range', 'nullable', 'date_format:H:i'],
            'end_time'   => ['required_if:mode,range', 'nullable', 'date_format:H:i', 'after:start_time'],
            'reason'     => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['block_date' => 'tanggal', 'start_time' => 'jam mulai', 'end_time' => 'jam selesai', 'reason' => 'alasan'];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty() || $this->input('mode') !== 'range') {
                return;
            }

            $svc = app(AvailabilityService::class);
            $s   = $svc->toMinutes($this->input('start_time'));
            $e   = $svc->toMinutes($this->input('end_time'));

            if ($s < $svc->openMinutes() || $e > $svc->closeMinutes()) {
                $validator->errors()->add('start_time', sprintf(
                    'Rentang jam harus berada dalam jam operasional %s–%s WIB.',
                    config('booking.open_time'), config('booking.close_time')
                ));
            }
        }];
    }
}