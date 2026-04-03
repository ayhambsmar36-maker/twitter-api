<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Authetication extends Controller
{
    public function register(Request $request)
    {


        $validate = Validator::make($request->all(), [
            "email" => "required|email|unique:users,email",
            "name" => "required|unique:users,name|min:3|max:20",
            "password" => "required|confirmed|min:8|max:50"
        ]);
        if ($validate->fails()) {
            return response()->json([
                "status" => "fail register",
                "error" => $validate->errors()
            ], 422);
        }


        $data = $validate->validated();
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return response()->json([
            "status" => "success register",

        ], 201);
    }
    public function login(Request $request)
    {

        $validate = Validator::make($request->all(), [
            "email" => "email|required",
            "password" => "required|min:8"
        ]);
        if ($validate->fails()) {


            return response()->json([
                "status" => "fail login",
                "errors" => $validate->errors()

            ], 422);
        }


        if (!Auth::attempt($validate->validated())) {
            return response()->json([
                "status" => "fail login",
                "messeage" => "invalid email or password"
            ], 401);
        }
        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            "status" => "success login",
            "user" => $user,
            "token" => $token

        ], 201);
    }
}
