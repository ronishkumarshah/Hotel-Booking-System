<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_pricing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->integer('guest_count');
            $table->decimal('price_per_night', 10, 2);
            $table->timestamps();
            
            $table->unique(['room_id', 'guest_count']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_pricing');
    }
};