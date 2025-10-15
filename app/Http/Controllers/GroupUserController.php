<?php

namespace App\Http\Controllers;

use App\Http\Requests\GroupUsers\StoreGroupUserRequest;
use App\Http\Requests\GroupUsers\UpdateGroup_UserRequest;
use App\Http\Resources\GroupUserResource;
use App\Models\GroupUser;

class GroupUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return GroupUserResource::collection(
            GroupUser::query()
                ->with(['user', 'group'])
                ->get()
            );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGroupUserRequest $request, GroupUser $groupUser)
    {
        $data = $request->validated();

        $groupUser = GroupUser::query()->create($data);

        return GroupUserResource::make($groupUser->load(['user', 'group']));
    }

    /**
     * Display the specified resource.
     */
    public function show(GroupUser $groupUser)
    {
        return response()->json(
            GroupUserResource::make($groupUser->load(['user', 'group']))
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGroup_UserRequest $request, GroupUser $groupUser)
    {
        $data = $request->validated();

        $groupUser->update($data);

        return response()->json(
            GroupUserResource::make($groupUser->load(['user', 'group'])->refresh())
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GroupUser $groupUser)
    {
        $groupUser->delete();

        return response()->noContent();
    }
}
