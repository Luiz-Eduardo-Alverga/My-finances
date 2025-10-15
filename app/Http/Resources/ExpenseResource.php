<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property mixed $id
 * @property mixed $group_id
 * @property mixed $user_id
 * @property mixed $category_id
 * @property mixed $account_id
 * @property mixed $description
 * @property mixed $total_amount
 * @property mixed $divided
 * @property mixed $split_rule
 * @property mixed $date
 * @property mixed $total_installments
 * @property mixed $category
 * @property mixed $account
 * @property mixed $installments
 */
class ExpenseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "description" => $this->description,
            "total_amount" => $this->total_amount,
            "divided" => $this->divided,
            "total_installments" => $this->total_installments,
            "date" => $this->date,
            "category" => $this->whenLoaded('category', function () {
                return [
                    "id" => $this->category->id,
                    "name" => $this->category->name,
                ];
            }),
            "account" => $this->whenLoaded('account', function () {
                return [
                    "id" => $this->account->id,
                    "name" => $this->account->name,
                ];
            }),
            "split_rule" => $this->split_rule,
            "installments" => $this->whenLoaded('installments', function () {
                return $this->installments->map(function ($installment) {
                    return [
                        "id" => $installment->id,
                        "amount" => $installment->installment_amount,
                        "number" => $installment->installment_number,
                        "due_date" => $installment->due_date,
                    ];
                });
            }),
        ];
    }
}
