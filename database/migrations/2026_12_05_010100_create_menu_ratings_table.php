<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')
                ->constrained('menus')
                ->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->string('rater_token', 64);
            $table->timestamps();

            $table->unique(['menu_id', 'rater_token']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_ratings');
    }
};
