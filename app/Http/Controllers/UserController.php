<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return UserResource::collection(User::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        // Ensure password is hashed. The User model uses the `password` cast where
        // available; if not, fall back to Hash::make.
        if (method_exists(User::class, 'getCasts') && array_key_exists('password', (new User())->getCasts())) {
            // If the model casts password as 'hashed', we can pass the plain value
            $user = User::create($validated);
        } else {
            $validated['password'] = Hash::make($validated['password']);
            $user = User::create($validated);
        }

        return (new UserResource($user))->response()->setStatusCode(201);
    }
}
