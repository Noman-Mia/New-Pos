<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Helper\JWTToken; 

class UserController extends Controller
{
    function UserRegistration(Request $request){
        try{
             User::create([
            'firstName' => $request->input('firstName'),
            'lastName' => $request->input('lastName'),
            'email' => $request->input('email'),
            'mobile' => $request->input('mobile'),
            'password' => $request->input('password'),
        ]);
        }catch(\Exception $e){
            return response()->json([
                'status'=> 'error',
                'message' => 'Registration failed: '.$e->getMessage()
            ], 500);
        }
       
    }

    function UserLogin(Request $request){
        $count=User::where('email','=',$request->input('email'))
        ->where('password','=',$request->input('password'))
        ->count();
        if($count==1){
            $token = JWTToken::CreateToken($request->input('email'));
            return response()->json([
                'status'=>'success',
                'message'=>'User Login successful',
                'token'=> $token
            ],200);
        }else{
            return response()->json([
                'status'=>'failed',
                'message'=>'unAuthorized'
            ],200);
        }
    }
}
    