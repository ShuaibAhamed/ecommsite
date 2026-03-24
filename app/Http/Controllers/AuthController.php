<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function signup(Request $request){

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|confirmed|min:8',
            'type'     => 'required|in:merchant,buyer',
            'status'   => 'required|in:active,inactive',
        ]);

        $img = null;
        if($request->hasFile('profile_img')){
            $img = $request->file('profile_img')->store('profiles','public');
        }

        User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'profile_img' => $img,
            'type'        => $request->type,
            'status'      => $request->status,
        ]);

        return redirect('/')->with('signup_success', 'Account created successfully! Please login.');
    }

    public function login(Request $request){
        
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email','password');

        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect('/products');
        }

        return back()->with('error','Invalid login credentials')->withInput($request->only('email','name'));
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
