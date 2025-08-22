<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('wellness_interests', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
        });
        Schema::create('user_wellness_interest', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('wellness_interest_id')->constrained()->cascadeOnDelete();
            $table->unique(['user_id','wellness_interest_id']);
        });

        Schema::create('wellbeing_pillars', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
        });
        Schema::create('user_wellbeing_pillar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('wellbeing_pillar_id')->constrained()->cascadeOnDelete();
            $table->unique(['user_id','wellbeing_pillar_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_wellbeing_pillar');
        Schema::dropIfExists('wellbeing_pillars');
        Schema::dropIfExists('user_wellness_interest');
        Schema::dropIfExists('wellness_interests');
    }
};
