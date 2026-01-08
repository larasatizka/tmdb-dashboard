<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Movie; 
use App\Models\SyncLog;
use App\Models\Genre;
use Carbon\Carbon;

class MovieSyncController extends Controller
{
    //
    public function sync()
{
    // 1️⃣ Ambil mapping genre: tmdb_id => name
    $genreMap = Genre::pluck('name', 'tmdb_id');

    // 2️⃣ Ambil data movie dari TMDB (API PUBLIK)
    $response = Http::get(
        config('services.tmdb.url') . '/movie/popular',
        [
            'api_key' => config('services.tmdb.key')
        ]
    );

    foreach ($response['results'] as $item) {

        // 3️⃣ Konversi genre ID → nama genre
        $genreNames = collect($item['genre_ids'])
            ->map(fn ($id) => $genreMap[$id] ?? null)
            ->filter()
            ->values()
            ->toArray();

        // 4️⃣ Simpan movie ke database
        Movie::updateOrCreate(
            ['api_id' => $item['id']],
            [
                'title' => $item['title'],
                'release_date' => $item['release_date'],
                'genre' => $genreNames,
                'rating' => $item['vote_average']
            ]
        );
    }

    // 5️⃣ Catat waktu terakhir sync (opsional tapi bagus)
    SyncLog::updateOrCreate(
        ['type' => 'tmdb_movies'],
        ['last_synced_at' => now()]
    );

    return response()->json([
        'message' => 'Movie berhasil disinkronisasi dengan nama genre',
        'total' => count($response['results'])
    ]);
}


}
