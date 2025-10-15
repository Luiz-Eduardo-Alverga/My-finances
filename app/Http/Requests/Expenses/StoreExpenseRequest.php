<?php

namespace App\Http\Requests\Expenses;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExpenseRequest extends FormRequest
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
            "group_id" => ["required",
                Rule::exists("groups", "id")->whereNull("deleted_at")
            ],
            "user_id" => ["required",
                Rule::exists("users", "id")->whereNull("deleted_at")
            ],
            "account_id" => ["required",
                Rule::exists("accounts", "id")->whereNull("deleted_at")
            ],
            "category_id" => ["required",
                Rule::exists("categories", "id")->whereNull("deleted_at")
            ],
            "description" => ["required"],
            "total_amount" => ["required"],
            "date" => ["required"],
            "total_installments" => ["required", "integer"],
            "divided" => ["required"],
            "split_rule" => ["required"],
        ];
    }
}
