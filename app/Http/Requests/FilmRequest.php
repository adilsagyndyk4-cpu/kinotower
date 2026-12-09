<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FilmRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'duration' => ['required', 'integer', 'between:1,65535'],
            'year_of_issue' => ['required', 'integer', 'between:1901,2155'],
            'age' => ['required', 'integer', 'between:0,255'],
            'link_img' => ['nullable', 'url:http,https', 'max:255'],
            'link_kinopoisk' => ['nullable', 'url:http,https', 'max:255'],
            'link_video' => ['required', 'url:http,https', 'max:255'],
        ];
    }
}
