<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $this->input('features_text', '')) ?: [];
        $lines = array_values(array_filter(array_map('trim', $lines), fn ($l) => $l !== ''));

        $this->merge([
            'slug'     => Str::slug((string) ($this->input('slug') ?: $this->input('name', ''))),
            'features' => $lines,
        ]);
    }

    public function rules(): array
    {
        return [
            'name'           => ['required', 'string', 'max:150'],
            'slug'           => ['required', 'string', 'max:150', Rule::unique('packages', 'slug')->ignore($this->route('package'))],
            'category'       => ['required', Rule::in(['photo', 'video', 'combo'])],
            'description'    => ['nullable', 'string', 'max:2000'],
            'price'          => ['required', 'numeric', 'min:0', 'max:999999999'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:12'],
            'features'       => ['nullable', 'array', 'max:12'],
            'features.*'     => ['string', 'max:120'],
            'is_active'      => ['required', 'boolean'],
            'sort_order'     => ['nullable', 'integer', 'min:0', 'max:65535'],
            'cover_image'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_cover'   => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama paket', 'slug' => 'slug', 'category' => 'kategori', 'price' => 'harga',
            'duration_hours' => 'durasi', 'features' => 'fitur', 'cover_image' => 'gambar sampul',
            'sort_order' => 'urutan',
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'Slug sudah dipakai paket lain. Ubah nama atau isi slug manual.',
        ];
    }
}