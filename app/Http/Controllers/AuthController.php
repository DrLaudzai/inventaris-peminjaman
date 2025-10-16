<?php

// app/Http/Controllers/Api/AuthController.php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    public function login(Request $r){
        if(!Auth::attempt($r->only('email','password')))
        return response()->json(['message'=>'Login gagal'],401);
    $u = Auth::user();
    return response()->json([
    'token' => $u->createToken('api')->plainTextToken,
    'user'  => ['id'=>$u->id,'name'=>$u->name,'email'=>$u->email],
    ]);
    }
}
