<?php

namespace App\Http\Requests\GroupUsers;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGroupUserRequest extends FormRequest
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
                "required", "integer", "exists:groups,id",
                Rule::exists('groups', 'id')->whereNull('deleted_at'),

            ],
            "user_id" => [
                "required", "integer", "exists:users,id",
                Rule::exists('users', 'id')->whereNull('deleted_at')
            ],
        ];
    }
}
