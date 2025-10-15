<?php

namespace App\Http\Controllers;

use App\Http\Requests\Expenses\StoreExpenseRequest;
use App\Http\Requests\Expenses\UpdateExpenseRequest;
use App\Http\Resources\ExpenseResource;
use App\Models\Expense;
use App\Models\ExpensesInstallments;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return ExpenseResource::collection(
            Expense::query()
                ->with(['category', 'account', 'installments'])
                ->paginate(10)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreExpenseRequest $request)
    {
        $data = $request->validated();

        $expense = Expense::query()->create($data);

        if( $data['divided'] == 1) {
            $total_installment = $data['total_amount'] / $data['total_installments'];

            for ($i = 1; $i <= $data['total_installments']; $i++) {
                ExpensesInstallments::query()->create([
                    'expense_id' => $expense->id,
                    'installment_amount' => $total_installment,
                    'installment_number' => $i,
                    'due_date' => $expense->date
                ]);
            }
        } else {
            ExpensesInstallments::query()->create([
                'expense_id' => $expense->id,
                'installment_amount' => $expense->total_amount,
                'installment_number' => 1,
                'due_date' =>  $expense->date
            ]);
        }

        return ExpenseResource::make($expense);

    }

    /**
     * Display the specified resource.
     */
    public function show(Expense $expense)
    {
        return response()->json(
            ExpenseResource::make($expense->load(['category','account','installments']))
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateExpenseRequest $request, Expense $expense)
    {
        $data = $request->validated();

        $expense->update($data);

        return response()->json(
            ExpenseResource::make($expense->load(['category','account','installments'])->fresh())
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return response()->noContent();
    }
}
