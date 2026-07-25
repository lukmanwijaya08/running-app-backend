<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user'); // admin atau user
            $table->decimal('height', 5, 2)->nullable(); // dalam cm
            $table->decimal('weight', 5, 2)->nullable(); // dalam kg
            $table->string('main_target')->nullable(); // weight_loss, speed, endurance
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'height', 'weight', 'main_target']);
        });
    }
};