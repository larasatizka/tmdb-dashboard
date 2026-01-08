<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sync_logs', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // contoh: tmdb_movies
            $table->timestamp('last_synced_at');
            $table->timestamps();
        });        
    }

    public function down(): void
    {
        Schema::dropIfExists('sync_logs');
    }
};
