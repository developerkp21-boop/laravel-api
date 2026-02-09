<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
class Authcontroller extends Controller
{
     public function register(Request $request){
     
     $validator=Validator::make($request->all(),[
           'firstName' => 'required|string|max:255',
            'lastName'  => 'required|string|max:255',
            'password'  => 'required|string|min:8',
            'email'=>'required|email|unique:users'
     ]);
     if($validator->fails()){
        return response()->json([
        'success'=>false,
        'message'=>'validation error',
        'errors'=>$validator->errors(),
        ],422);
     }
     
     $user = User::create([
    'name'     => $request->firstName . ' ' . $request->lastName,
    'email'    => $request->email,
    'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'data' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ]
        ], 201);
            }


     public function login(Request $request)
     {
       $validator=Validator::make($request->all(),[
       'email'=>'required|email',
       'password'=>'required',
       ]);

       if($validator->fails()){
         return response()->json([
            'success'=>false,
            'message'=>'validation error ',
            'errors'=>$validator->errors(),
         ],422);
       }
       $credentials=$request->only(['email','password']);

        if(! $token = Auth::guard('api')->attempt($credentials))
            {
  
                return response()->json([
                'success' => false,
                    'message' => 'Invalid email or password',
                ],401);

            }     
     
          $user = Auth::guard('api')->user();
          // 5️⃣ Success response with JWT token
         return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'token'   => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60,
            'user' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ]
        ], 200);
   }
}