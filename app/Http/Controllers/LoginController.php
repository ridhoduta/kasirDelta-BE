<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    //
    function login(Request $request){
       $request->validate([
        'name' => 'required',
        'password' => 'required',
        'device_name' => 'required',
    ]);
 
    $user = User::where('name', $request->name)
                ->orWhere('email', $request->name)
                ->first();
 
    if (! $user || ! Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'name' => ['The provided credentials are incorrect.'],
        ]);
    }
 
    return $user->createToken($request->device_name)->plainTextToken; 
        
    }

    function getUser(Request $request) {
        return $request->user();
    }
    function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['logout berhasil']);
    }
}
