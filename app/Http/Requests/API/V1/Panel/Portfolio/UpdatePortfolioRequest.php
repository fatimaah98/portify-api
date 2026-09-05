<?php

namespace App\Http\Requests\API\V1\Panel\Portfolio;

use App\Enum\TemplateEnum;
use App\Services\V1\General\Template\GetUserTemplatesService;
use App\Services\V1\Panel\Portfolio\UpdatePortfolioService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdatePortfolioRequest extends FormRequest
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
            "cv" => ['nullable', "file", "max:10240"],
            /* sometimes, not nullable: an empty template arrives as null and the dto only accepts a string */
            "template" => ['sometimes', "string", Rule::in(array_column($this->availableTemplates(), "value"))],
            "is_published" => ['nullable', "boolean"],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            "template.in" => UpdatePortfolioService::TEMPLATE_NOT_IN_PACKAGE_MESSAGE,
        ];
    }

    /**
     * Templates the package of the authenticated user covers.
     *
     * @return TemplateEnum[]
     */
    private function availableTemplates(): array
    {
        return (new GetUserTemplatesService())->execute($this->user());
    }
}
