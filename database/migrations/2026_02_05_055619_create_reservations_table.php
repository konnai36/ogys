<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_day_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('quantity');
            $table->time('pickup_time');
            $table->string('note', 255)->nullable();
            $table->timestamp('picked_up_at')->nullable()->index();
            $table->timestamps();

            $table->unique(['event_day_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};