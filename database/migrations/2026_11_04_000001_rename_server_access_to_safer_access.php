<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('categories')
            ->where('slug', 'server-access')
            ->update([
                'name' => 'Safer Access',
                'slug' => 'safer-access',
                'description' => 'Materi kerangka kerja Safer Access (Akses Lebih Aman) dan operasional.',
            ]);
    }

    public function down(): void
    {
        DB::table('categories')
            ->where('slug', 'safer-access')
            ->update([
                'name' => 'Server Access',
                'slug' => 'server-access',
                'description' => 'Materi dasar sistem server, jaringan, keamanan, dan hak akses.',
            ]);
    }
};
