<?php

namespace App\Http\Requests\API\V1\Admin\User;

use App\Models\User;
use App\Services\UserDomainService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserDomainRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input("domain"))) {
            $this->merge([
                "domain" => app(UserDomainService::class)->normalize($this->input("domain")),
            ]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var User|null $user */
        $user = $this->route("user");

        return [
            "domain" => [
                "required",
                "string",
                "max:255",
                "regex:/^(?=.{1,253}$)(?!-)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?)(?:\.(?!-)[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?)*$/",
                Rule::unique("users", "domain")->ignore($user?->id),
            ],
        ];
    }
}
