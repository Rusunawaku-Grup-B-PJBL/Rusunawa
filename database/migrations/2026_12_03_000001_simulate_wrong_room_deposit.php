<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// BUG SIMULASI (Pertemuan 11, Bug 3): deposit kamar B-202 sengaja dibuat salah.
return new class extends Migration
{
    public function up(): void
    {
        DB::table('rooms')->where('code', 'B-202')->update(['deposit' => 750]);
    }

    public function down(): void
    {
        DB::table('rooms')->where('code', 'B-202')->update(['deposit' => 750000]);
    }
};