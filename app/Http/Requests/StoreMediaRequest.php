<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
                'unique:media,title',
            ],
            'genre' => 'required|string|max:100',
            'type' => 'required|in:Film,Novel',
            'year' => 'nullable|integer|min:1800|max:2100',
            'duration' => 'nullable|integer|min:1',
            'quality' => 'nullable|string|max:50',
            'author' => 'nullable|string|max:255',
            'pages' => 'nullable|integer|min:1',

            // Validasi thumbnail
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }
}
