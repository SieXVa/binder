<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE ketertarikan_investor MODIFY COLUMN status ENUM('interested','connected','rejected') NOT NULL DEFAULT 'interested'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('ketertarikan_investor')->where('status', 'rejected')->update(['status' => 'interested']);

        DB::statement("ALTER TABLE ketertarikan_investor MODIFY COLUMN status ENUM('interested','connected') NOT NULL DEFAULT 'interested'");
    }
};
