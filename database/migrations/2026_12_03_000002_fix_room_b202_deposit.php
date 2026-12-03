<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// FIX Bug 3 (Pertemuan 11): kembalikan deposit kamar B-202 ke nilai asli seeder.
return new class extends Migration
{
    public function up(): void
    {
        DB::table('rooms')->where('code', 'B-202')->update(['deposit' => 750000]);
    }

    public function down(): void
    {
        DB::table('rooms')->where('code', 'B-202')->update(['deposit' => 750]);
    }
};