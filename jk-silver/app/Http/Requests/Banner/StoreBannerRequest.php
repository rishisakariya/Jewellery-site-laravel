<?php

namespace App\Http\Requests\Banner;

use Illuminate\Foundation\Http\FormRequest;

class StoreBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:4096'],
            'link_url' => ['nullable', 'url'],
            'is_active' => ['nullable', 'boolean'],
            'position' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'Banner image is required.',
            'image.image' => 'File must be an image.',
            'image.max' => 'Image size must not exceed 4MB.',
            'link_url.url' => 'Link URL must be a valid URL.',
        ];
    }

    protected function failedAuthorization()
    {
        abort(403, 'Unauthorized action.');
    }
}
