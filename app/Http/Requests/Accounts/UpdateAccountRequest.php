<?php

namespace App\Http\Requests\Accounts;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAccountRequest extends FormRequest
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
            "group_id" => ["exists:groups,id",
                Rule::exists("groups", "id")->whereNull("deleted_at")
            ],
            "user_id" => ["exists:users,id",
                 Rule::exists("users", "id")->whereNull("deleted_at")
            ],
            "name" => ["string", "max:255", "min:3"],
            "account_limit" => ["regex:/^\d{1,8}(\.\d{1,2})?$/", "min:1"],
            "color" => ["string", "max:255"],
        ];
    }
}
