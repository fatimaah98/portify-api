<?php

namespace App\Http\Requests\API\V1\Panel\Contact;

use App\Enum\ContactPlatformEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CreateContactRequest extends FormRequest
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
            "platform" => ['required', "integer", Rule::enum(ContactPlatformEnum::class)],
            "key" => ["required", "string"],
            "value" => ["required", "string"],
        ];
    }
}
