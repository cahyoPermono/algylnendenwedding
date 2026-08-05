<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Guest;
use App\Models\Wish;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User for Algyl & Nenden
        User::create([
            'name' => 'Algyl & Nenden Admin',
            'email' => 'admin@algylnenden.wedding',
            'password' => bcrypt('nendenalgyl2026'),
        ]);

        // Sample Guests
        $sampleGuests = [
            ['name' => 'Cahyo Ira Family', 'slug' => 'cahyo-ira-family', 'category' => 'keluarga-nenden', 'max_guests' => 4],
            ['name' => 'Budi Santoso', 'slug' => 'budi-santoso', 'category' => 'teman-algyl', 'max_guests' => 2],
            ['name' => 'Siti Nurhaliza', 'slug' => 'siti-nurhaliza', 'category' => 'teman-nenden', 'max_guests' => 2],
            ['name' => 'Rahmat Hidayat', 'slug' => 'rahmat-hidayat', 'category' => 'kantor', 'max_guests' => 1],
            ['name' => 'Keluarga Besar Oky Trikorriyana', 'slug' => 'keluarga-besar-oky-trikorriyana', 'category' => 'keluarga-nenden', 'max_guests' => 5],
        ];

        foreach ($sampleGuests as $g) {
            Guest::create($g);
        }

        // Sample Wishes
        Wish::create([
            'guest_name' => 'Cahyo Ira Family',
            'message' => 'Selamat untuk Nenden & Algyl! Semoga menjadi keluarga yang sakinah, mawaddah, warahmah. Aamiin.',
            'is_approved' => true,
        ]);

        Wish::create([
            'guest_name' => 'Budi Santoso',
            'message' => 'Lancar-lancar sampai hari H bro Algyl & mba Nenden! Turut berbahagia.',
            'is_approved' => true,
        ]);
    }
}
