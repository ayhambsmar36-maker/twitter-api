<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function profile(string $id)
    {
        if (!Auth::user()) {
            return response()->json([
                "status" => "fail",
                "errors" => [
                    "user" => "is not login access denied",

                ]
            ], 422);
        }
        $user = User::find($id);
        if (!$user) {

            return response()->json([
                "status" => "fail",
                "errors" => [
                    "user" => "is not found or id is wrong",
                    "id" => "is required"
                ]
            ], 422);
        }
        return response()->json([
            "status" => "success",
            "user" => new UserResource($user)
        ], 200);
    }
    public function update(Request $request,string $id){
        $user=User::find($id);
        if(!$user){
             return response()->json([
                "status" => "fail",
                "errors" => [
                    "user" => "is not found or id is wrong",
                    "id" => "is required"
                ]
            ], 422);
        }
        $validate=Validator::make($request->all(),[
             "name"=>"required|min:3|max:40|unique:users,name",
             
        ]);
    }
}
