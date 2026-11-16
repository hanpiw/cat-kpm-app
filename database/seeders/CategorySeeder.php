<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Kepalangmerahan',
                'slug' => 'kepalangmerahan',
                'description' => 'Materi seputar sejarah, prinsip dasar, dan gerakan kepalangmerahan.',
                'sort_order' => 1,
            ],
            [
                'name' => 'HPI',
                'slug' => 'hpi',
                'description' => 'Materi seputar Hukum Perikemanusiaan Internasional dan Konvensi Jenewa.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Safer Access',
                'slug' => 'safer-access',
                'description' => 'Materi kerangka kerja Safer Access (Akses Lebih Aman) dan operasional.',
                'sort_order' => 3,
            ],
        ];

        // Migrasi bila sebelumnya tersimpan dengan slug server-access
        $existing = Category::where('slug', 'server-access')->first();
        if ($existing) {
            $existing->update([
                'name' => 'Safer Access',
                'slug' => 'safer-access',
                'description' => 'Materi kerangka kerja Safer Access (Akses Lebih Aman) dan operasional.',
            ]);
        }

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
