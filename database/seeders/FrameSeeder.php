<?php

namespace Database\Seeders;

use App\Models\Frame;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class FrameSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus frame lama di luar koleksi resmi Snaptic
        Frame::whereNotIn('name', [
            'Snaptic Royal Collage',
            'Snaptic Silver Lace',
            'Snaptic Crimson Pop',
            'Snaptic Cinema Ticket',
            'Snaptic Captured with Love',
            'Snaptic Olive Sparkle',
                        'Snaptic Pink Hearts & Bunny',
            'Super Denim Y2K',
            'Barbie HGN 2026 Denim',
            'Gingham Bear Teacher Day 2026',
            'Retro Window Collage',
            'Snapbox Navy Lace',
            'Best Friends Pink Gingham',
            'Snapbox Receipt Strip',
        ])->delete();

        // Generate seluruh 7 frame PNG + koordinat slot
        Artisan::call('snapbox:create-editorial-frame');
    }
}
