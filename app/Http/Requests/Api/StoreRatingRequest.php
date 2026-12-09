<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

class StoreRatingRequest extends OwnUserRequest
{
    public function rules(): array
    {
        return [
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'ball' => ['required', 'integer', 'between:1,5'],
        ];
    }
}
