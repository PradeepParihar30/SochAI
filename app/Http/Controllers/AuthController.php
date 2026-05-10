<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /* ─────────────────────────────
       SIGNUP
    ───────────────────────────────*/
    public function signup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        session([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
        ]);

        return response()->json([
            'success' => true,
            'redirect' => '/chat',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    /* ─────────────────────────────
       LOGIN
    ───────────────────────────────*/
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password.',
            ], 401);
        }

        session([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
        ]);

        return response()->json([
            'success' => true,
            'redirect' => '/chat',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    /* ─────────────────────────────
       LOGOUT
    ───────────────────────────────*/
    public function logout(Request $request)
    {
        $request->session()->flush();

        return response()->json([
            'success' => true,
            'redirect' => '/login',
        ]);
    }

    /* ─────────────────────────────
       CHECK SESSION (optional helper)
    ───────────────────────────────*/
    public function me(Request $request)
    {
        if (!session('user_id')) {
            return response()->json(['authenticated' => false], 401);
        }

        return response()->json([
            'authenticated' => true,
            'user' => [
                'id' => session('user_id'),
                'name' => session('user_name'),
                'email' => session('user_email'),
            ],
        ]);
    }

    /* ─────────────────────────────
   GUEST LOGIN
───────────────────────────────*/
    public function guest(Request $request)
    {
        $request->session()->flush();

        session([
            'user_id' => null,       // no real user
            'user_name' => 'Guest User',
            'user_email' => null,
            'is_guest' => true,       // ← flag that unlocks /chat
        ]);

        return response()->json([
            'success' => true,
            'redirect' => '/chat',
        ]);
    }
}