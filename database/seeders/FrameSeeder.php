<?php

namespace Database\Seeders;

use App\Models\Frame;
use Illuminate\Database\Seeder;

class FrameSeeder extends Seeder
{
    public function run(): void
    {
        Frame::whereNotIn('name', [
            'Snaptic Royal Collage',
            'Snaptic Silver Lace',
            'Snaptic Crimson Pop',
            'Snaptic Cinema Ticket',
            'Snaptic Captured with Love',
            'Snaptic Olive Sparkle',
            'Snaptic Pink Hearts & Bunny',
        ])->delete();
    }
}
