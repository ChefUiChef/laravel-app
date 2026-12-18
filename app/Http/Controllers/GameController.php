<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request as Request;
use App\Models\Category;
use App\Models\Platform;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $featured = Game::where('featured', true)->first();
        $topRated = Game::orderByDesc('rating')->limit(6)->get();

        if(!$featured) return null;
        $games = Game::query()
        ->when($request->query('category'), fn ($query, $id) =>
            $query->where('category_id', $id))
        ->get();

        /**/
/* patch $categories */
        return view('home', ['games' => Game::all(), 'featured' => $featured, 'topRated' => $topRated, 'category' => $categories]);
    }

    public function show(int $id)
    {
        return view('game-detail', ['game' => Game::findOrFail($id)]);
    }

    public function create() {
        return view('game.create', ['categories' => Category::all(), 'platforms' => Platform::all()]);
    }
}
