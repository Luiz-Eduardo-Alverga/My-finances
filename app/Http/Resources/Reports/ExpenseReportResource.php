<?php

namespace App\Http\Resources\Reports;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class ExpenseReportResource extends JsonResource
{
    private int $groupId;

    public function __construct(Collection $resource, $groupId)
    {
        parent::__construct($resource);
        $this->groupId = $groupId;
    }

    public function toArray($request): array
    {

        $groupedByUser = $this->resource
            ->groupBy('user_id')
            ->map(function ($items) {

                $userTotalInstallments = $items->sum(function ($i) {
                    return (int) $i->records;
                });

                $userTotalAmount = $items->sum(function ($i) {
                    return (float) $i->total;
                });

                return [
                    'userId'   => $items->first()->user_id,
                    'userName' => $items->first()->user_name,
                    'total'    => $userTotalAmount,
                    'records'  => $userTotalInstallments,
                    'accounts' => $items->map(function ($item) {
                        return [
                            'accountId'   => $item->account_id,
                            'accountName' => $item->account_name,
                            'total'       => (float) $item->total,
                            'records'     => (int) $item->records,
                        ];
                    })->values()
                ];
            })->values();

        return [
            'meta' => [
                'groupId'         => $this->groupId,
                'totalUsers'      => $groupedByUser->count(),
                'totalAmount'     => $groupedByUser->sum('total'),
                'totalInstallments' => $groupedByUser->sum('records'),
            ],
            'data' => $groupedByUser,
        ];
    }
}
