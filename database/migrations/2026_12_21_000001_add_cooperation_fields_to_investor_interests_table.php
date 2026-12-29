<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ketertarikan_investor', function (Blueprint $table) {
            $table->date('start_date')->nullable()->after('status');
            $table->date('end_date')->nullable()->after('start_date');
            $table->string('cooperation_type')->nullable()->after('end_date');
            $table->decimal('funding_amount', 15, 2)->nullable()->after('cooperation_type');
            $table->string('signature_path')->nullable()->after('funding_amount');
            $table->string('document_number')->nullable()->after('signature_path');
            $table->timestamp('completed_at')->nullable()->after('document_number');
        });

        DB::statement("ALTER TABLE ketertarikan_investor MODIFY COLUMN status ENUM('interested','connected','rejected','pending','on_progress','completed') NOT NULL DEFAULT 'pending'");
        DB::table('ketertarikan_investor')->where('status', 'interested')->update(['status' => 'pending']);
        DB::table('ketertarikan_investor')->where('status', 'connected')->update(['status' => 'on_progress']);
        DB::statement("ALTER TABLE ketertarikan_investor MODIFY COLUMN status ENUM('pending','on_progress','completed','rejected') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE ketertarikan_investor MODIFY COLUMN status ENUM('interested','connected','rejected','pending','on_progress','completed') NOT NULL DEFAULT 'interested'");
        DB::table('ketertarikan_investor')->where('status', 'pending')->update(['status' => 'interested']);
        DB::table('ketertarikan_investor')->where('status', 'on_progress')->update(['status' => 'connected']);
        DB::table('ketertarikan_investor')->where('status', 'completed')->update(['status' => 'connected']);
        DB::statement("ALTER TABLE ketertarikan_investor MODIFY COLUMN status ENUM('interested','connected','rejected') NOT NULL DEFAULT 'interested'");

        Schema::table('ketertarikan_investor', function (Blueprint $table) {
            $table->dropColumn([
                'start_date',
                'end_date',
                'cooperation_type',
                'funding_amount',
                'signature_path',
                'document_number',
                'completed_at',
            ]);
        });
    }
};
