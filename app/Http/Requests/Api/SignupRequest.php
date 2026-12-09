<?php

namespace App\Http\Requests\Api;

class SignupRequest extends ProfileRequest
{
    public function rules(): array
    {
        return parent::rules() + [
            'password' => ['required', 'string', 'min:6', 'max:65536'],
        ];
    }
}
