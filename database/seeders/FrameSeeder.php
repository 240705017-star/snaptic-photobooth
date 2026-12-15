<?php

namespace Database\Seeders;

use App\Models\Frame;
use App\Models\Photostrip;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FrameSeeder extends Seeder
{
    public function run(): void
    {
        $officialNames = [
            'Snaptic Royal Collage',
            'Snaptic Silver Lace',
            'Snaptic Crimson Pop',
            'Snaptic Cinema Ticket',
            'Snaptic Captured with Love',
            'Snaptic Olive Sparkle',
            'Snaptic Pink Hearts & Bunny',
        ];

        $orphanFrames = Frame::whereNotIn('name', $officialNames)->get();

        foreach ($orphanFrames as $frame) {
            $slugFile = public_path('images/frames/' . Str::slug($frame->name) . '.png');
            $overlayFile = $frame->overlay_image ? public_path('images/frames/' . basename($frame->overlay_image)) : null;

            // Hanya hapus frame lama bawaan yang tidak memiliki file aset gambar fisik
            if (!file_exists($slugFile) && (!$overlayFile || !file_exists($overlayFile))) {
                $frame->slots()->delete();
                Photostrip::where('frame_id', $frame->id)->delete();
                $frame->delete();
            }
        }
    }
}