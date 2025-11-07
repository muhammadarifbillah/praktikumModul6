<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Perpustakaan;
use App\Models\Buku;

class PerpustakaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Perpustakaan::factory()
            ->count(5) // 5 perpustakaan
            ->create()
            ->each(function ($perpustakaan) {
                // setiap perpustakaan punya 5 buku
                Buku::factory()->count(5)->create([
                    'perpustakaan_id' => $perpustakaan->id,
                ]);
            });
    }
}
