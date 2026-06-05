<?php

namespace App\Http\Requests\API\V1\Panel\Project;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class CreateProjectRequest extends FormRequest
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
            "title" => ['required', 'string'],
            "summary" => ['required', 'string'],
            "description" => ['required', 'string'],
            "image" => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:10240'],
            "tags" => ['nullable', 'array'],
            "links" => ["nullable", "array"],
            "links.*.label" => ["required", 'string'],
            "links.*.link" => ['required', 'string', "active_url"],
        ];
    }
}
