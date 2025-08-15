<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
/**
 * @group Auth
 *
 * Register a new user
 *
 * Registers a new user. After registration, the user must log in to receive an access token.
 *
 * @bodyParam name string required User's full name. Example: John Doe
 * @bodyParam email string required User's email. Example: john@example.com
 * @bodyParam password string required Password. Example: secret123
 * @bodyParam confirm_password string required Must match password. Example: secret123
 *
 * @response 200 {
 *   "status": 1,
 *   "message": "User registered successfully",
 *   "data": {
 *     "user": "John Doe",
 *     "email": "john@example.com"
 *   }
 * }
 */
    public function register(Request $request){
        $validator = Validator::make($request->all(), [
            "name" => "required",
            "email" => "required|email",
            "password" => "required",
            "confirm_password" => "required|same:password"
        ]);
        if ($validator->fails()) {
            return response()->json([
                "status" => 0,
                "message" => "Validation error",
                "data" => $validator->errors()->all()
            ]);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password)
        ]);

        $response = [];
        $response['user'] = $user->name;
        $response['email'] = $user->email;

        return response()->json([
            "status" => 1,
            "message" => "User registered",
            "data" => $response

        ]);
    }

     /**
     * @group Auth
     *
     * Login a user
     *
     * user can login with (OAuth with passport) and reuturn an access token.
     *
     * @bodyParam email string required User's email. Example: john@example.com
     * @bodyParam password string required User's password. Example: secret123
     *
     * @response 200 {
     *   "status": 1,
     *   "message": "User login",
     *   "data": {
     *     "token": "eyJ0eXAiOiJKV1QiLCJhbGci...",
     *     "user": "John Doe",
     *     "email": "john@example.com"
     *   }
     * }
       * @response 401 {
    *   "status": 0,
    *   "message": "User unthentication",
    *   "data": null
    * }
     */

    public function login(Request $request)
    {
        if (Auth::attempt(["email" => $request->email,"password" => $request->password ])) {
            $user = Auth::user();

            $response = [];
            $response['token'] = $user->createToken("MyMovieApp")->accessToken;
            $response['user'] = $user->name;
            $response['email'] = $user->email;

            return response()->json([
                "status" => 1,
                "message" => "User login",
                "data" => $response

            ]);
         }

         return response()->json([
            "status" => 0,
            "message" => "User unthentication",
            "data" => null

        ]);
    }
}
