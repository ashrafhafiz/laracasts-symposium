<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\Support\Facades\Auth;

class ConferenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $conferences = Conference::query()
            ->withExists(['favoritedByUsers as is_favorited' => function ($query) {
                $query->where('users.id', Auth::id());
            }])
            ->orderBy('start_date')
            ->get();

        return view('conferences.index', compact('conferences'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Conference $conference)
    {
        $conference->loadExists(['favoritedByUsers as is_favorited' => function ($query) {
            $query->where('users.id', Auth::id());
        }]);

        return view('conferences.show', compact('conference'));
    }

    /**
     * Toggle the authenticated user's favorite status for the given conference.
     */
    public function favorite(Conference $conference)
    {
        $conference->toggleFavorite(Auth::user());

        return response()->json([
            'favorited' => $conference->isFavoritedBy(Auth::user()),
        ]);
    }
}
