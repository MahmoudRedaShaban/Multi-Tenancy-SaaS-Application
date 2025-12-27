<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisteredTenantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'company' => 'required|string|max:255',
            'domain' => 'required|string|unique:domains|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => ['required','confirmed', Password::default()],
        ];
    }

    protected function prepareForValidation()
    {
        // handel var domain concatenet domain.central_doamin and using cheack if found in db or not
        $this->merge([

            'domain' => $this->domain . '.'. config('tenancy.central_domains')[0]
        ]);
    }
}
