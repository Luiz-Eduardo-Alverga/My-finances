<?php

namespace App\Http\Requests\Accounts;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAccountRequest extends FormRequest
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
            "group_id" => ["required", "exists:groups,id",
                Rule::exists("groups", "id")->whereNull("deleted_at")
            ],
            "user_id" => ["required", "exists:users,id",
                Rule::exists("users", "id")->whereNull("deleted_at")
            ],
            "name" => ["required", "string", "max:255", "min:3"],
            "account_limit" => ["required"],
            "color" => ["required", "string", "max:255"],
        ];
    }
}
