<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PortfolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title'        => ['required', 'string', 'max:150'],
            'category'     => ['required', Rule::in(['photo', 'video', 'combo'])],
            'package_id'   => ['nullable', 'integer', 'exists:packages,id'],
            'video_url'    => ['nullable', 'url', 'max:255'],
            'description'  => ['nullable', 'string', 'max:2000'],
            'is_featured'  => ['required', 'boolean'],
            'sort_order'   => ['nullable', 'integer', 'min:0', 'max:65535'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul', 'category' => 'kategori', 'package_id' => 'paket',
            'video_url' => 'link video', 'image' => 'gambar', 'sort_order' => 'urutan',
        ];
    }
}