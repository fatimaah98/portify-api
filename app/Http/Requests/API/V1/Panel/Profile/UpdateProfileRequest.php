<?php

namespace App\Http\Requests\API\V1\Panel\Profile;

use App\Enum\UserStatusEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "avatar" => ["nullable", 'image', 'mimes:jpeg,jpg,png,webp', 'max:10240'],
            "logo" => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:10240'],
            "job_title" => ['nullable', 'string'],
            "experience" => ['nullable', 'string'],
            "location" => ["nullable", "string"],
            "quote" => ['nullable', 'string'],
            "about" => ['nullable', 'string'],
            /* the status the portfolio shows (open to work, hired ...), checked against the enum so a
               value the model cast cannot read never reaches the column */
            "status" => ['nullable', 'integer', Rule::in(array_column(UserStatusEnum::cases(), "value"))],
            "fullname" => ['nullable', 'string'],
            "email" => ['nullable', 'string', 'email'],
            "password" => ['nullable', 'string', 'min:8', "confirmed"],
            "current_password" => ['required_with:password', 'string', 'min:8'],
            "skills" => ['nullable', 'array'],
            "skills.*.title" => ['nullable', 'string'],
            "skills.*.percent" => ['nullable', 'integer', "min:0", "max:100"],
            "skills.*.description" => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            "status.in" => "وضعیت انتخاب‌شده معتبر نیست.",
        ];
    }
}
