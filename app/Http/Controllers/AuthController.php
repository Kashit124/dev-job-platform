<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect($request->user()->homeRoute());
        }

        return back()->withErrors(['email' => 'Email or password is wrong.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register', ['posts' => JobPost::POSTS]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role'     => ['required', Rule::in(['developer', 'recruiter'])],
            'post'     => ['required_if:role,developer', 'nullable', Rule::in(JobPost::POSTS)],
        ]);

        // recruiters do not have a post
        if ($data['role'] === 'recruiter') {
            $data['post'] = null;
        }

        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->homeRoute())->with('success', 'Account created. Welcome!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
