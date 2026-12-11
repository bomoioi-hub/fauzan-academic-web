<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            SuperAdminSeeder::class,
            SettingSeeder::class,
            MediaArticleSeeder::class, // konten asli, bukan data demo
            PublicationSeeder::class,  // publikasi asli dari SINTA/Crossref; mencegah publikasi contoh dibuat
        ]);

        // Data demonstrasi: lewati dengan SEED_DEMO=false di .env untuk instalasi produksi yang bersih.
        if (filter_var(env('SEED_DEMO', true), FILTER_VALIDATE_BOOLEAN)) {
            $this->call(DemoContentSeeder::class);
        }
    }
}
