<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('badge_type'); // fuel_explorer, investment_master, etc.
            $table->integer('level')->default(0); // 0-5 levels per badge
            $table->integer('progress')->default(0); // Current progress toward next level
            $table->boolean('unlocked')->default(false);
            $table->timestamp('unlocked_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'badge_type']);
            $table->index(['user_id', 'unlocked']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_achievements');
    }
};
