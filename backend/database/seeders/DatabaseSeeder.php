<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Safe to run more than once. No users are seeded: use gabacloud:make-admin. */
    public function run(): void
    {
        $categories = [
            'templates' => 'Templates',
            'ebooks-guides' => 'eBooks & Guides',
            'source-code' => 'Source Code',
            'design-assets' => 'Design Assets',
        ];

        $position = 0;
        foreach ($categories as $slug => $name) {
            Category::firstOrCreate(['slug' => $slug], ['name' => ['en' => $name], 'position' => ++$position]);
        }
    }
}
