<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change kategori column from ENUM to VARCHAR to accept any string value
        // Using raw SQL to avoid doctrine/dbal dependency issues
        DB::statement("ALTER TABLE laporans MODIFY kategori VARCHAR(255) NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original ENUM if needed
        DB::statement("ALTER TABLE laporans MODIFY kategori ENUM('Kebakaran', 'Medis', 'Pencurian') NOT NULL");
    }
};
