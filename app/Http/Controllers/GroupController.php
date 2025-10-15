<?php

namespace App\Http\Controllers;

use App\Http\Requests\Groups\StoreGroupRequest;
use App\Http\Requests\Groups\UpdateGroupRequest;
use App\Http\Resources\GroupResource;
use App\Http\Resources\UserResource;
use App\Models\Group;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return GroupResource::collection(Group::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGroupRequest $request, Group $group)
    {
        $group = $request->validated();

        return GroupResource::make(
            Group::query()->create($group)
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Group $group)
    {
        return response()->json(
            GroupResource::make($group)
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGroupRequest $request, Group $group)
    {
        $group->update($request->validated());

        return response()->json(
            UserResource::make($group->refresh())
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Group $group)
    {
        $group->delete();

        return response()->noContent();
    }
}
