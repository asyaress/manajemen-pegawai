<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    public function login (){
    return view('login');

    }
    public function loginproses (Request $request){
        if(Auth::attempt($request->only('email', 'password'))){
        return redirect()->intended('/');
        }

        return back()->with('loginerror','Login Gagal!');

    }

    public function register(){
        return view('register');
    }
    public function registeruser(Request $request){
        User::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'password'=> bcrypt($request->password),
            'remember_token'=> Str::random(60),
        ]);
        return redirect('/login');
    }
    public function logout(Request $request): RedirectResponse{
        Auth::logout();
 
    $request->session()->invalidate();
 
    $request->session()->regenerateToken();
 
    return redirect('/login');
    }
}

