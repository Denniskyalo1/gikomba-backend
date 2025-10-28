<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;


class AuthController extends Controller
{
    function register(Request $request) 
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role'=> ['nullable', Rule::in(['buyer','seller'])],
        ]);

        if ($validate->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validate->errors()->getMessages()
            ], 422);
        }

        $validated = $validate->validated();

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($validated['password']);
        $user->role = $validated['role'] ?? 'buyer';
        if($user->save()) {
            $user->sendEmailVerificationNotification();
            return response()->json([
                'status' => 'success',
                'message' => 'User registered successfully, please check your email to verify your account.'
            ], 201);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to register user'
            ], 500);
        }

    }

    function login(Request $request) {
        
        $validate = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validate->errors()->getMessages()
            ], 200);
        }

        $validated = $validate->validated();

        if(Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password']
        ])) {
            $user = Auth::user();
            if (!$user->hasVerifiedEmail()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please verify your email first. Check your inbox.',
                'email_verified' => false
            ], 403);
        }
            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'status' => 'success',
                'data' => [
                    'user' => $user,
                    'access_token' => $token,
                ],
                'message' => 'Login successful',
                
            ], 200);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid credentials'
            ], 401);
        }
    }
}
