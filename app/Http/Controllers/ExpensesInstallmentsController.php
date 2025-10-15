<?php

namespace App\Http\Controllers;

use App\Models\ExpensesInstallments;
use App\Http\Requests\StoreExpensesInstallmentsRequest;
use App\Http\Requests\UpdateExpensesInstallmentsRequest;

class ExpensesInstallmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreExpensesInstallmentsRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ExpensesInstallments $expensesInstallments)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ExpensesInstallments $expensesInstallments)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateExpensesInstallmentsRequest $request, ExpensesInstallments $expensesInstallments)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ExpensesInstallments $expensesInstallments)
    {
        //
    }
}
