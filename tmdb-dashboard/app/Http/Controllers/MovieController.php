<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie; 
use Illuminate\Support\Facades\DB;

class MovieController extends Controller
{
    //
    // public function index(){
    //     return Movie::orderBy('updated_at','desc')->get();
    // }

    // READ + SEARCH + SORT + FILTER
    public function index(Request $request)
    {
        $query = Movie::query();

        // TITLE
        if ($request->filled('title')) {
            $query->where('title', 'ilike', '%' . $request->title . '%');
        }

        if ($request->filled('rating')) {
            if($request->rating == 7){
                $query->where('rating', '>=', $request->rating);
            }
            if($request->rating == 8){
                $query->where('rating', '>=', $request->rating);
            }
        }

        if ($request->filled('search')) {
            $query->where('title', 'ilike', '%' . $request->search . '%');
        }

        // GENRE (array json)
        if ($request->filled('genre')) {
            $query->whereJsonContains('genre', $request->genre);
        }

        // RATING
        if ($request->filled('rating_min')) {
            $query->where('rating', '>=', $request->rating_min);
        }

        if ($request->filled('rating_max')) {
            $query->where('rating', '<=', $request->rating_max);
        }

        // RELEASE DATE
        if ($request->filled('release_from')) {
            $query->whereDate('release_date', '>=', $request->release_from);
        }

        if ($request->filled('release_to')) {
            $query->whereDate('release_date', '<=', $request->release_to);
        }

        // GENRE FILTER (POSTGRES JSONB)
        if ($request->filled('genre')) {
            $query->whereRaw(
                "genre::jsonb @> ?::jsonb",
                [json_encode([$request->genre])]
            );
        }

        // SORTING (default updated_at desc)
        $query->orderBy(
            $request->get('sort_by', 'updated_at'),
            $request->get('sort_dir', 'desc')
        );

        return response()->json($query->get());
    }


    // CREATE
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'release_date' => 'nullable|date',
            'genre' => 'nullable|array',
            'rating' => 'nullable|numeric'
        ]);

        return Movie::create($data);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $movie = Movie::findOrFail($id);

        $movie->update($request->only([
            'title', 'release_date', 'genre', 'rating'
        ]));

        return $movie;
    }

    // DELETE
    public function destroy($id)
    {
        Movie::destroy($id);

        return response()->json(['message' => 'Deleted']);
    }
}
