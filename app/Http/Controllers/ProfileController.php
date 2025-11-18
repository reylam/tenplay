<?php

namespace App\Http\Controllers;

use App\Models\Friend;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        return view('profiles.index', compact('profile'));
    }

    public function search($username)
    {
        $user = User::where('username', $username)->first();
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        return view('profiles.search', compact('user', 'profile'));
    }

    public function edit()
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        return view('profiles.edit', compact('profile'));
    }

    public function editApi()
    {
        $city = Http::get('https://zulham.ahlitani.com/geo/v1')->json();
        return response()->json([
            $city
        ]);
    }

    public function update(Request $request)
    {
        $profile = Profile::where('user_id', Auth::user()->id)->first();

        $profile->update($request->all());

        return redirect()->back()->with('success', 'Success Update Your Profile');
    }

    public function updateStatus(Request $request)
    {
        if (Auth::check()) {
            // Ambil user yang sedang login
            $user = Auth::user()->profile;

            // Update status
            $user->status = $request->status;

            // Simpan perubahan
            $user->save();
        }

        return response()->json(['message' => 'Status updated successfully']);
    }

    public function addFriend(Request $request)
    {
        Friend::create([
            'add_id' => Auth::user()->id,
            'accept_id' => $request->userId,
        ]);

        return redirect()->back()->with('succes', 'Add Friend Success');
    }

    public function unfriend($id)
    {
        $friend = Friend::where('add_id', Auth::user()->id)->where('accept_id', $id)->first();

        $friend->delete();

        return redirect()->back()->with('succes', 'Add Friend Success');
    }

    public function friend()
    {
        $friends = Auth::user()->friends;

        return view('profiles.friend', compact('friends'));
    }
}
