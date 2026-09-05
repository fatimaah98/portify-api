<?php

namespace App\Http\Requests\API\V1\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "fullname" => ['required', 'string', 'min:2'],
            "email" => ['sometimes', 'email', 'unique:users,email'],
            /* one account per mobile number, so the rule mirrors the unique index on the column */
            "phone" => ['required', 'string', 'ir_mobile:zero', 'unique:users,phone'],
            "password" => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            "fullname.required" => "نام و نام خانوادگی را وارد کنید.",
            "fullname.min" => "نام و نام خانوادگی باید حداقل ۲ حرف باشد.",
            "email.email" => "ایمیل معتبر نیست.",
            "email.unique" => "این ایمیل قبلاً ثبت شده است.",
            "phone.required" => "شماره موبایل را وارد کنید.",
            "phone.ir_mobile" => "شماره موبایل معتبر نیست.",
            "phone.unique" => "با این شماره موبایل قبلاً ثبت‌نام شده است.",
            "password.required" => "رمز عبور را وارد کنید.",
            "password.min" => "رمز عبور باید حداقل ۸ کاراکتر باشد.",
            "password.confirmed" => "تکرار رمز عبور با رمز عبور یکسان نیست.",
        ];
    }
}
