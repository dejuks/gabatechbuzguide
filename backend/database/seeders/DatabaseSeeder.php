<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Safe to run more than once. No users are seeded here: see DemoUsersSeeder. */
    public function run(): void
    {
        $categories = [
            'product' => [
                'templates' => 'Templates',
                'ebooks-guides' => 'eBooks & Guides',
                'source-code' => 'Source Code',
                'design-assets' => 'Design Assets',
            ],
            'article' => [
                'technology' => 'Technology',
                'business' => 'Business',
                'accounting-finance' => 'Accounting & Finance',
                'ai-productivity' => 'AI & Productivity',
            ],
        ];

        foreach ($categories as $type => $items) {
            $position = 0;
            foreach ($items as $slug => $name) {
                Category::firstOrCreate(
                    ['slug' => $slug],
                    ['type' => $type, 'name' => ['en' => $name], 'position' => ++$position],
                );
            }
        }

        $this->call(PageSeeder::class);
    }
}
