<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister(){
        return view('auth.register');
    }

    public function register(Request $r)
    {
        $r->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6|confirmed'
        ]);

        $user = User::create([
            'name'=>$r->name,
            'email'=>$r->email,
            'password'=>Hash::make($r->password),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function showLogin(){
        return view('auth.login');
    }

    public function login(Request $r)
    {
        $r->validate(['email'=>'required|email','password'=>'required']);

        if(Auth::attempt($r->only('email','password'))){
            $r->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['email'=>'Invalid credentials']);
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/login');
    }

    public function edit(){
        return view('profile.edit');
    }

    public function update(Request $r){
        $user = $r->user();
        $r->validate(['name'=>'required','email'=>'required|email|unique:users,email,'.$user->id]);
        $user->name = $r->name;
        $user->email = $r->email;
        if($r->filled('password')){
            $r->validate(['password'=>'min:6|confirmed']);
            $user->password = Hash::make($r->password);
        }
        $user->save();
        return back()->with('success','Profile updated');
    }
}
