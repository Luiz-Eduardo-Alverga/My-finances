<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property mixed $id
 * @property mixed $group_id
 * @property mixed $color
 * @property mixed $user_id
 * @property mixed $name
 * @property mixed $account_limit
 */
class AccountResource extends JsonResource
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
            "group_id" => $this->group_id,
            "user_id" => $this->user_id,
            "name" => $this->name,
            "account_limit" => $this->account_limit,
            "color" => $this->color
        ];
    }
}
