<?php

namespace App\Http\Requests\API\V1\Panel\Project;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateProjectRequest extends FormRequest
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
            "title" => ["sometimes", 'nullable', 'string'],
            "summary" => ["sometimes", 'nullable', 'string'],
            "description" => ["sometimes", 'nullable', 'string'],
            "tags" => ["sometimes", 'nullable', 'array'],
            "image" => ["sometimes", 'nullable', 'image', 'mimes:jpeg,jpg,png', 'max:10240'],
            "links" => ["nullable", "array"],
            "links.*.label" => ["required", 'string'],
            "links.*.link" => ['required', 'string', "active_url"],
        ];
    }
}
