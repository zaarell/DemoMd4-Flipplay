<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $media = $this->route('medium');

        return [
            'title' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('media', 'title')->ignore($media?->id),
            ],
            'thumbnail' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'genre' => 'sometimes|required|string|max:100',
            'type' => 'sometimes|required|in:Film,Novel',
            'year' => 'sometimes|nullable|integer|min:1800|max:2100',
            'duration' => 'sometimes|nullable|integer|min:1',
            'quality' => 'sometimes|nullable|string|max:50',
            'author' => 'sometimes|nullable|string|max:255',
            'pages' => 'sometimes|nullable|integer|min:1',
        ];
    }
}
