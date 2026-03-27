<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
 

class AuthController extends Controller
{
    public function registerPage() {
        return view('registerPage');
    }
 
    public function register(Request $request) {
        $validated = $request->validate([
            "name"=>"required",
            "email"=>"required|email|unique:users",
            "phone_number"=>"nullable|string|regex:/^[0-9]{10,13}$/",
            "password"=>"required|min:8|confirmed"
        ]);
 
        $validated["password"] = Hash::make($validated["password"]);
 
        User::create($validated);
 
        return redirect('/login')->with('success', 'Registration successful! Please login.');
    }

    public function loginPage() {
        return view('loginPage');
    }
 
    public function login(Request $request) {
        $validated = $request->validate([
            "email"=>"required|email",
            "password"=>"required"
        ]);
 
        if(Auth::attempt($validated)){
            $request->session()->regenerate();
 
            return redirect('/');
        }
 
        return redirect('/login');
    }

    public function logout(Request $request) {
        Auth::logout();
 
        $request->session()->invalidate();
        $request->session()->regenerate();
 
        return redirect('/');
    }
 
}
