<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Check if homestay_id column exists and rename it to room_id
            if (Schema::hasColumn('bookings', 'homestay_id')) {
                $table->renameColumn('homestay_id', 'room_id');
            }
        });
    }

    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Rename back from room_id to homestay_id
            if (Schema::hasColumn('bookings', 'room_id')) {
                $table->renameColumn('room_id', 'homestay_id');
            }
        });
    }
};