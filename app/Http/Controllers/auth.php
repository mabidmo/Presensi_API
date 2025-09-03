<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;


class auth extends Controller
{
    public function User() {
        return auth::User();
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:8',
            'nopeg' => 'required|string|max:20|unique:users',
            'birthplace_date' => 'required|date_format:d-m-Y', // Example format: 08-06-2024
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors());
        }

        $birthplace_date = Carbon::createFromFormat('d-m-Y', $request->birthplace_date)->format('Y-m-d');

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nopeg' => $request->nopeg,
            'password' => Hash::make($request->password),
            'birthplace_date' => $birthplace_date,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Register succesfully',
            'data' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer'
        ]);
    }
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string', 
            'password' => 'required|string',
        ]);

        $user = auth::User();

        $user = User::where('email', $request->login);

        if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'message' => 'Email atau password salah'
        ], 401);
    }
        
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login success',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'role' => $user->role
        ]);
    }

    public function logout()
    {
    // auth()->user()->tokens()->delete();
    return response()->json([
        'message' => 'logout success'
    ]);
    }

}
