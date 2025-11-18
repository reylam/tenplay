<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GamesController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'slug' => 'required|unique:games,slug',
            'thumbnail' => 'required|mimes:png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validator failed',
                'errors' => $validator->errors()
            ], 403);
        }

        $request->file('thumbnail')->move(public_path() . "/games", "$request->slug.png");


        $game = Game::create([
            'title' => $request->title,
            'slug' => $request->slug,
            'thumbnail' => "/games/$request->slug.png"
        ]);

        return response()->json([
            'message' => 'Games Successful Created',
            'data' => $game
        ], 201);
    }

    public function read($slug)
    {
        $game = Game::where('slug', $slug)->first();

        $view = "games.{$slug}";
        return view($view, compact('game'));
    }
}
