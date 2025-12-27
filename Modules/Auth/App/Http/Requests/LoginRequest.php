<?php

namespace Modules\Auth\App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */

    public function rules(): array
    {
        return [
            'mobile'   => 'required|string|exists:users,mobile',
            'password' => 'required|string|min:3',
        ];
    }

    public function messages(): array
    {
        return [
            'mobile.required'   => 'شماره همراه را وارد کنید.',
            'mobile.exists'     => 'کاربری با این شماره یافت نشد.',
            'password.required' => 'رمز عبور را وارد کنید.',
            'password.min'      => 'رمز عبور باید حداقل 6 کاراکتر باشد.',
        ];
    }
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
