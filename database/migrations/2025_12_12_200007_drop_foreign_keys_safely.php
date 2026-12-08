<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Check if foreign key exists before dropping
        $foreignKeys = DB::select("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_NAME = 'bookings' AND CONSTRAINT_NAME LIKE '%foreign%'");
        
        Schema::table('bookings', function (Blueprint $table) use ($foreignKeys) {
            foreach ($foreignKeys as $fk) {
                if (strpos($fk->CONSTRAINT_NAME, 'room_id') !== false) {
                    $table->dropForeign($fk->CONSTRAINT_NAME);
                }
            }
        });
    }

    public function down(): void
    {
        // Do nothing
    }
};