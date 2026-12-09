<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilmIndexRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'page' => ['sometimes', 'integer', 'min:1'],
            'size' => ['sometimes', 'integer', 'min:1'],
            'sortBy' => ['sometimes', Rule::in(['name', 'year', 'rating'])],
            'sortDir' => ['sometimes', Rule::in(['asc', 'desc'])],
            'category' => ['sometimes', 'integer', 'min:0'],
            'country' => ['sometimes', 'integer', 'min:0'],
            'search' => ['nullable', 'string'],
        ];
    }
}
