<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query');
        

        $profile = Profile::where('user_id', Auth::user()->id)->first();

        $users = User::where('username', 'like', "%$query%")->get();

        $games = Game::where('title', 'like', "%$query%")->get();


        return view('results', compact('users', 'games', 'query', 'profile'));
    }
}
