<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function stats(Request $request)
    {
        $from = $request->from
            ? Carbon::parse($request->from)
            : now()->subMonth()->startOfDay();

        $to = $request->to
            ? Carbon::parse($request->to)
            : now()->endOfDay();
            
        $genreCount = [];

        Movie::whereBetween('release_date', [$from, $to])
            ->whereNotNull('genre')
            ->get()
            ->each(function ($movie) use (&$genreCount) {

                $genres = is_array($movie->genre)
                    ? $movie->genre
                    : explode(',', $movie->genre);

                foreach ($genres as $g) {
                    $name = trim($g);
                    if ($name === '') continue;

                    $genreCount[$name] = ($genreCount[$name] ?? 0) + 1;
                }
            });

        arsort($genreCount);

        $topGenres = collect($genreCount)
            ->take(5)
            ->map(fn ($total, $genre) => [
                'label' => $genre,
                'value' => $total
            ])
            ->values();

        $moviesPerDate = Movie::whereBetween('release_date', [$from, $to])
            ->selectRaw('DATE(release_date) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $totalMovies = Movie::whereBetween('release_date', [$from, $to])->count();

        $avgRating = Movie::whereBetween('release_date', [$from, $to])
            ->whereNotNull('rating')
            ->avg('rating');

        $ratingTrend = Movie::whereBetween('release_date', [$from, $to])
            ->selectRaw("to_char(release_date, 'YYYY-MM') as month, AVG(rating) as avg_rating")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $topGenre = collect($genreCount)->sortDesc()->keys()->first();

        $latestMovie = Movie::whereBetween('release_date', [$from, $to])->orderBy('release_date', 'desc')->first();
            
        return response()->json([
            'summary' => [
                'total_movies' => $totalMovies,
                'avg_rating' => round($avgRating, 2),
                'top_genre' => $topGenre,
                'latest_movie' => $latestMovie?->title
            ],
            'genres' => $topGenres,
            'dates' => $moviesPerDate,
            'rating_trend' => $ratingTrend,
        ]);
    }
    
    public function summary()
    {
        // ======================
        // HITUNG TOP GENRE
        // ======================
        $genreCount = [];

        Movie::select('genre')->whereNotNull('genre')->get()
            ->each(function ($movie) use (&$genreCount) {
                $genres = is_array($movie->genre)
                    ? $movie->genre
                    : explode(',', $movie->genre);


                foreach ($genres as $g) {
                    $name = trim($g);
                    if ($name === '') continue;

                    $genreCount[$name] = ($genreCount[$name] ?? 0) + 1;
                }
            });

        arsort($genreCount);

        $topGenres = collect($genreCount)
            ->take(5)
            ->map(fn ($total, $genre) => [
                'genre' => $genre,
                'total' => $total
            ])
            ->values();

        return response()->json([
            // SUMMARY
            'total_movies' => Movie::count(),
            'avg_rating' => round(Movie::avg('rating'), 1),

            // TOP GENRE (AMAN)
            'top_genres' => $topGenres,

            // MOVIES BY YEAR
            'movies_by_year' => Movie::selectRaw(
                'EXTRACT(YEAR FROM release_date) as year, COUNT(*) as total'
            )
            ->groupBy('year')
            ->orderBy('year')
            ->get(),
        ]);
    }
}
