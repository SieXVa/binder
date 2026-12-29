<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE profil_umkm MODIFY COLUMN status ENUM('active','pending','rejected','inactive') NOT NULL DEFAULT 'active'");
    }

    public function down(): void
    {
        DB::table('profil_umkm')->where('status', 'inactive')->update(['status' => 'active']);

        DB::statement("ALTER TABLE profil_umkm MODIFY COLUMN status ENUM('active','pending','rejected') NOT NULL DEFAULT 'active'");
    }
};
