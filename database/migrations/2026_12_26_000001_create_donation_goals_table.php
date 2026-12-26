<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('donation_goals', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100);
            $table->decimal('target_amount', 18, 2);
            $table->text('command_text');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->dateTime('reached_at')->nullable();
            $table->timestamps();

            $table->index(['starts_at', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_goals');
    }
};
