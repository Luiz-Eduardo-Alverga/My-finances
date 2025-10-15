<?php

namespace App\Http\Requests\Expenses;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExpenseRequest extends FormRequest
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
            "group_id" => [
                Rule::exists("groups", "id")->whereNull("deleted_at")
            ],
            "user_id" => [
                Rule::exists("users", "id")->whereNull("deleted_at")
            ],
            "account_id" => [
                Rule::exists("accounts", "id")->whereNull("deleted_at")
            ],
            "category_id" => [
                Rule::exists("categories", "id")->whereNull("deleted_at")
            ],
            "description" => [],
            "total_amount" => [],
            "date" => [],
            "total_installments" => [ "integer"],
            "divided" => [],
            "split_rule" => [],
        ];
    }
}
