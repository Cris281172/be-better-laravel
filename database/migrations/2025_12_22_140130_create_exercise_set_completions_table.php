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
        Schema::create('exercise_set_completions', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('exercise_completion_id');
            $table->unsignedInteger('order');
            $table->unsignedInteger('count');
            $table->unsignedInteger('weight')->nullable();
            $table->boolean('completed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exercise_set_completions');
    }
};
