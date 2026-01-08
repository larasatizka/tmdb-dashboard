<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Models\Genre;

class GenreController extends Controller
{
    /**
     * Sync genre dari API publik TMDB
     */
    public function sync()
    {
        $response = Http::get(
            config('services.tmdb.url') . '/genre/movie/list',
            [
                'api_key' => config('services.tmdb.key')
            ]
        );

        foreach ($response['genres'] as $g) {
            Genre::updateOrCreate(
                ['tmdb_id' => $g['id']],
                ['name' => $g['name']]
            );
        }

        return response()->json([
            'message' => 'Genre berhasil disinkronisasi',
            'total' => count($response['genres'])
        ]);
    }

    /**
     * Ambil semua genre (untuk dropdown / chart)
     */
    public function index()
    {
        return Genre::orderBy('name')->get();
    }
}
