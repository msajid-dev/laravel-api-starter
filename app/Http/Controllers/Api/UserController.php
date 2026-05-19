<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponse;

class UserController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->success(UserResource::collection(User::with('roles')->paginate(20)));
    }

    public function show(User $user)
    {
        return $this->success(new UserResource($user->load('roles')));
    }

    public function destroy(User $user)
    {
        $user->delete();
        return $this->success(null, 'User deleted');
    }
}
