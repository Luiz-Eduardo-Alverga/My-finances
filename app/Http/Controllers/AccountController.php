<?php

namespace App\Http\Controllers;

use App\Http\Requests\Accounts\StoreAccountRequest;
use App\Http\Requests\Accounts\UpdateAccountRequest;
use App\Http\Resources\AccountResource;
use App\Models\Account;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return AccountResource::collection(
            Account::query()
            ->with(['group', 'user'])
            ->paginate()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAccountRequest $request)
    {
        $data = $request->validated();

        $account = Account::query()->create($data);

        return AccountResource::make(
            $account->load([ 'user', 'group'])
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Account $account)
    {
        return response()->json(
            AccountResource::make($account->load(['user', 'group']))
        );
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAccountRequest $request, Account $account)
    {
        $data = $request->validated();

        $account->update($data);

        return response()->json(
            AccountResource::make($account->load(['user', 'group'])->refresh())
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Account $account)
    {
        $account->delete();

        return response()->noContent();
    }
}
