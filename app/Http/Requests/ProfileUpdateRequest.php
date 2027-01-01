<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['string', 'max:255'],
            // Same rule as registration: single word, 2-15 chars ("Li", "Bo"), no family name.
            'nickname' => ['nullable', 'string', 'min:2', 'max:15', 'regex:/^\S+$/'],
            'email' => ['email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id)],
            // nothing else is the student's to change: not the class, nor the address, which the city gives
        ];
    }

    public function messages(): array
    {
        return ['nickname.*' => __('login.register.bad_nickname')];
    }
}
