<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function dashboard()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();
        $games = Game::all();

        return view('dashboard', compact('profile', 'games'));
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'username' => 'required|min:3|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Profile::create([
            'user_id' => $user->id
        ]);

        Auth::login($user);


        return redirect()->route('dashboard')->with('success', 'Registration successful!');
    }

    public function login(Request $request)
    {
        $request->validate([
            'usernameEmail' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->usernameEmail)->orWhere('email', $request->usernameEmail)->first();


        if ($user && Auth::attempt([
            'username' => $request->usernameEmail,
            'password' => $request->password
        ]) || Auth::attempt([
            'email' => $request->usernameEmail,
            'password' => $request->password
        ])) {
            return redirect()->route('dashboard')->with('success', 'Login successful!');
        }


        return back()->withErrors(['usernameEmail' => 'Invalid credentials.'])->withInput();
    }
}
