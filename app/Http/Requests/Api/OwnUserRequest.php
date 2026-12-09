<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

abstract class OwnUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->is($this->route('user'));
    }
}
