<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_username' => ['required', 'string'],
            'user_password' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'invalid login',
            ], 401);
        }

        $user = User::where('user_username', $request->user_username)->first();

        if (!$user || !Hash::check($request->user_password, $user->user_password)) {
            return response()->json([
                'message' => 'username or password are incorrect'
            ], 401);
        }

        $token = $user->createToken('token');

        return response()->json([
            'message' => 'login success',
            'token' => $token->plainTextToken,
            'user' => $user,
        ]);
    }

    public function logout()
    {
        $user = Auth::user();

        $user->tokens()->delete();

        return response()->json([
            'message' => 'logout success'
        ]);
    }
}
