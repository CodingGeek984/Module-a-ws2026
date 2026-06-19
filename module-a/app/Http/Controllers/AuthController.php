<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'nullable|string|max:100',
            'phone'    => 'required|string|unique:users,phone',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        return response()->json(User::create([
            ...$data,
            'password' => Hash::make($data['password']),
            'role'     => 'user',
        ]), 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $data['login'])->orWhere('phone', $data['login'])->first();

        if (!$user || !Hash::check($data['password'], $user->password))
            return response()->json(['message' => 'Invalid credentials'], 401);

        $token = bin2hex(random_bytes(32));
        $user->update(['token' => $token]);

        return response()->json(['token' => $token, 'user' => $user]);
    }

    public function logout()
    {
        Auth::user()->update(['token' => null]);
        return response()->json(['message' => 'Logged out']);
    }

    public function profile()
    {
        return response()->json(Auth::user());
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'     => 'nullable|string|max:100',
            'phone'    => 'nullable|string|unique:users,phone,' . $user->id,
            'email'    => 'nullable|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
        ]);

        if (isset($data['password']))
            $data['password'] = Hash::make($data['password']);

        $user->update(array_filter($data, fn($v) => !is_null($v)));
        return response()->json($user->fresh());
    }

    public function myAdverts(Request $request)
    {
        $query = Auth::user()->adverts()->with(['category']);

        if ($request->filled('status')) {
            $request->validate(['status' => 'in:draft,moderation,declined,published,archived']);
            $query->where('status', $request->status);
        }

        return response()->json($query->orderBy('created_at', 'desc')->get());
    }
    
}