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
                'name' => 'Server Access',
                'slug' => 'server-access',
                'description' => 'Materi dasar sistem server, jaringan, keamanan, dan hak akses.',
                'sort_order' => 3,
            ],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
