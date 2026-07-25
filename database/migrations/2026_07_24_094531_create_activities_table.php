<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('distance', 8, 2); // dalam kilometer
            $table->integer('moving_time'); // dalam detik
            $table->integer('total_time'); // dalam detik
            $table->string('average_pace'); // format MM:SS
            $table->string('fastest_pace')->nullable(); // format MM:SS
            $table->decimal('elevation_gain', 8, 2)->default(0); // dalam meter
            $table->decimal('max_elevation', 8, 2)->default(0); // dalam meter
            $table->integer('steps')->nullable();
            $table->string('gpx_file_path')->nullable();
            $table->string('image_path')->nullable();
            $table->text('ai_analysis_summary')->nullable(); // Disiapkan untuk masa depan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};