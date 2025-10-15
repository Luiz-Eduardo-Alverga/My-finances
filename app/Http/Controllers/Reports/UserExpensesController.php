<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Http\Resources\Reports\ExpenseReportResource;
use App\Models\Expense;
use App\Models\ExpensesInstallments;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserExpensesController extends Controller
{
    public function getUserExpenses(Request $request, $groupId) {
        $expenses = DB::table('expense_installments as ei')
            ->join('expenses as e', 'e.id', '=', 'ei.expense_id')
            ->join('users as u', 'u.id', '=', 'e.user_id')
            ->join('accounts as a', 'a.id', '=', 'e.account_id')
            ->select(
                'u.id as user_id',
                'u.name as user_name',
                'a.id as account_id',
                'a.name as account_name',
                DB::raw('SUM(ei.installment_amount) as total'),
                DB::raw('COUNT(ei.id) as records')
            )
            ->where('e.group_id', $groupId)
            ->where('ei.deleted_at', "=", null)
            ->where('ei.deleted_at', "=", null);


        if ($request->filled('dateFrom') && $request->filled('dateTo')) {
            $expenses->whereBetween('ei.due_date', [$request->query('dateFrom'), $request->query('dateTo')]);
        }

        $expenses = $expenses
            ->groupBy('u.id', 'u.name', 'a.id', 'a.name')
            ->get();

        return  ExpenseReportResource::make($expenses, $groupId);

    }
}
