<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\GroupUser;
use App\Models\User;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $user = User::query()->create($request->validated());

        if($user){
            GroupUser::query()->create([
                'user_id' => $user->id,
                'group_id' => $request->group_id,
            ]);
        }

        return response()->json($user);
    }
}
