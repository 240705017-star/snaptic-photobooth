<?php

namespace Database\Seeders;

use App\Models\Frame;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SnapBoxSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin SnapBox',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456789'),
            'role' => 'admin',
        ]);

        // 2. Akun Demo User
        User::create([
            'name' => 'Akun Demo',
            'email' => 'test@gmail.com',
            'password' => Hash::make('123456789'),
            'role' => 'user',
        ]);

        // 3. 6 Template Frame Bawaan
        $frames = [
            [
                'name' => 'Noir Classic',
                'layout_type' => 'Strip 3',
                'slot_count' => 3,
                'bg_color' => '#14171D',
                'text_color' => '#D4FF33',
                'canvas_width' => 640,
                'canvas_height' => 1500,
                'is_active' => true,
                'slots' => [
                    ['x' => 40, 'y' => 40,  'width' => 560, 'height' => 420],
                    ['x' => 40, 'y' => 484, 'width' => 560, 'height' => 420],
                    ['x' => 40, 'y' => 928, 'width' => 560, 'height' => 420],
                ],
            ],
            [
                'name' => 'Cream Film',
                'layout_type' => 'Strip 4',
                'slot_count' => 4,
                'bg_color' => '#F4F1EA',
                'text_color' => '#1B1B1B',
                'canvas_width' => 640,
                'canvas_height' => 1920,
                'is_active' => true,
                'slots' => [
                    ['x' => 40, 'y' => 40,   'width' => 560, 'height' => 410],
                    ['x' => 40, 'y' => 474,  'width' => 560, 'height' => 410],
                    ['x' => 40, 'y' => 908,  'width' => 560, 'height' => 410],
                    ['x' => 40, 'y' => 1342, 'width' => 560, 'height' => 410],
                ],
            ],
            [
                'name' => 'Azure Grid',
                'layout_type' => 'Grid 2x2',
                'slot_count' => 4,
                'bg_color' => '#1E3A8A',
                'text_color' => '#FFFFFF',
                'canvas_width' => 1240,
                'canvas_height' => 1040,
                'is_active' => true,
                'slots' => [
                    ['x' => 40,  'y' => 40,  'width' => 560, 'height' => 420],
                    ['x' => 640, 'y' => 40,  'width' => 560, 'height' => 420],
                    ['x' => 40,  'y' => 484, 'width' => 560, 'height' => 420],
                    ['x' => 640, 'y' => 484, 'width' => 560, 'height' => 420],
                ],
            ],
            [
                'name' => 'Sunset Pop',
                'layout_type' => 'Strip 3',
                'slot_count' => 3,
                'bg_color' => '#F4A259',
                'text_color' => '#1B1B1B',
                'canvas_width' => 640,
                'canvas_height' => 1500,
                'is_active' => true,
                'slots' => [
                    ['x' => 40, 'y' => 40,  'width' => 560, 'height' => 420],
                    ['x' => 40, 'y' => 484, 'width' => 560, 'height' => 420],
                    ['x' => 40, 'y' => 928, 'width' => 560, 'height' => 420],
                ],
            ],
            [
                'name' => 'Mint Matcha',
                'layout_type' => 'Strip 4',
                'slot_count' => 4,
                'bg_color' => '#A7F3D0',
                'text_color' => '#064E3B',
                'canvas_width' => 640,
                'canvas_height' => 1920,
                'is_active' => true,
                'slots' => [
                    ['x' => 40, 'y' => 40,   'width' => 560, 'height' => 410],
                    ['x' => 40, 'y' => 474,  'width' => 560, 'height' => 410],
                    ['x' => 40, 'y' => 908,  'width' => 560, 'height' => 410],
                    ['x' => 40, 'y' => 1342, 'width' => 560, 'height' => 410],
                ],
            ],
            [
                'name' => 'Rose Velvet',
                'layout_type' => 'Grid 2x2',
                'slot_count' => 4,
                'bg_color' => '#881337',
                'text_color' => '#FFE4E6',
                'canvas_width' => 1240,
                'canvas_height' => 1040,
                'is_active' => true,
                'slots' => [
                    ['x' => 40,  'y' => 40,  'width' => 560, 'height' => 420],
                    ['x' => 640, 'y' => 40,  'width' => 560, 'height' => 420],
                    ['x' => 40,  'y' => 484, 'width' => 560, 'height' => 420],
                    ['x' => 640, 'y' => 484, 'width' => 560, 'height' => 420],
                ],
            ],
        ];

        foreach ($frames as $frameData) {
            $slots = $frameData['slots'];
            unset($frameData['slots']);

            $frame = Frame::create($frameData);

            foreach ($slots as $index => $slot) {
                $frame->slots()->create([
                    'slot_number' => $index + 1,
                    'x' => $slot['x'],
                    'y' => $slot['y'],
                    'width' => $slot['width'],
                    'height' => $slot['height'],
                ]);
            }
        }
    }
}