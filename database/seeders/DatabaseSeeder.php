<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Runs on every deploy, so it must never overwrite or resurrect anything the admins changed. */
    public function run(): void
    {
        $this->call(AdminUserSeeder::class);

        // Demo catalogue only on a brand-new, empty database.
        if (Category::count() === 0 && Product::count() === 0) {
            $this->call([
                CategorySeeder::class,
                ProductSeeder::class,
            ]);
        }
    }
}
