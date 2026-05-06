<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SyncHomeCategories extends Command
{
    protected $signature = 'categories:sync-home';
    protected $description = 'Sync all home page categories to the database';

    public function handle()
    {
        $homeCategories = [
            'Tops',
            'Bottoms',
            'Dresses',
            'Outerwear',
            'Shoes',
            'Bags',
            'Accessories',
            'Kids Wear',
            'Winter Wear',
            'Sports Wear',
            'Traditional Wear',
        ];

        $added = 0;
        $updated = 0;

        foreach ($homeCategories as $categoryName) {
            $slug = Str::slug($categoryName);

            $result = DB::table('categories')->updateOrInsert(
                ['slug' => $slug],
                [
                    'name' => $categoryName,
                    'slug' => $slug,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            // Check if it was inserted or updated
            $exists = DB::table('categories')->where('slug', $slug)->count();
            if ($result) {
                $added++;
            }
        }

        $this->info("✓ Categories synced successfully!");
        $this->info("Total categories in database: " . DB::table('categories')->count());
        $this->info("\nCategories added/updated:");
        foreach ($homeCategories as $cat) {
            $this->line("  • " . $cat);
        }
    }
}
