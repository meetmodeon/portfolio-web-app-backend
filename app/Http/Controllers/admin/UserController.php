<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

use function PHPUnit\Framework\isEmpty;

class UserController extends Controller
{
    
    public function getUser(Request $request){
        $user= $request->user();

        if(!$user){
            return response()->json([
                'status'=>false,
                'message'=>'Unauthorized'
            ],401);
        }
        
        return response()->json([
            'status'=>true,
            'data'=>$user
        ],200);
    }

    public function updatePassword(Request $request){
        $validator=Validator::make($request->all(),[
            'password'=>'required|min:8|confirmed'
        ]);
        if($validator->fails()){
            return response()->json([
                'status'=>false,
                'errors'=>$validator->errors()
            ],422);
        }
        $user=$request->user();
        if(!$user){
                return response()->json([
                    'status'=>false,
                    'errors'=>"User not found"
                ],404);
        }
        $user->password=Hash::make($request->password);
        return response()->json([
            'status'=>true,
            'message'=>'User password is updated successfully!!!'
        ],200);
    }
}
