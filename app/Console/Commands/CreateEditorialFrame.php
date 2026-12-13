<?php

namespace App\Console\Commands;

use App\Models\Frame;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CreateEditorialFrame extends Command
{
    protected $signature = 'snapbox:create-editorial-frame';
    protected $description = 'Generate semua 7 frame editorial & twin-strip Snaptic dengan ornamen penuh';

    public function handle()
    {
        $this->buildRoyalCollage();
        $this->buildSilverLace();
        $this->buildCrimsonPop();
        $this->buildCinemaTicket();
        $this->buildCapturedWithLove();
        $this->buildOliveSparkle();
                $this->buildPinkHeartsBunny();
        $this->buildSuperDenimY2K();
        $this->buildBarbieHgnDenim();
        $this->buildGinghamBearTeacher();
        $this->buildRetroWindowCollage();
        $this->buildKkStudioNavyLace();
        $this->buildBestFriendsPinkGingham();
        $this->buildReceiptTwinStrip();

        $this->info('Semua 7 frame Snaptic berhasil di-generate dengan ornamen lengkap!');
    }

    /**
     * 1. Snaptic Royal Collage (10 Foto: Slot 1-9 Grid Bawah, Slot 10 Besar Atas)
     */
    private function buildRoyalCollage(): void
    {
        $width = 1200;
        $height = 1500;
        $img = $this->createTransparentCanvas($width, $height);

        $obsidianBottom = imagecolorallocate($img, 12, 1, 4);
        $goldBright     = imagecolorallocate($img, 235, 202, 142);
        $goldMuted      = imagecolorallocatealpha($img, 229, 193, 133, 60);
        $creamText      = imagecolorallocate($img, 252, 246, 236);
        $transparent    = imagecolorallocatealpha($img, 0, 0, 0, 127);

        $topHeight = 630;
        for ($y = 0; $y < $topHeight; $y++) {
            $ratio = $y / $topHeight;
            $r = (int) (94 * (1 - $ratio) + 38 * $ratio);
            $g = (int) (13 * (1 - $ratio) + 4 * $ratio);
            $b = (int) (32 * (1 - $ratio) + 13 * $ratio);
            imageline($img, 0, $y, $width, $y, imagecolorallocate($img, $r, $g, $b));
        }

        imagefilledrectangle($img, 0, $topHeight, $width, $height, $obsidianBottom);
        imagesetthickness($img, 3);
        imageline($img, 0, $topHeight, $width, $topHeight, $goldBright);
        imagerectangle($img, 20, 20, $width - 21, $topHeight - 20, $goldMuted);
        $this->drawBoldStringUp($img, 72, (int) ($topHeight * 0.62), 'Snaptic', $creamText, 2);

        $slotsData = [];
        $gridStartY = $topHeight + 10;
        $gridHeight = $height - $gridStartY - 10;
        $gap = 12;
        $cellW = (int) (($width - ($gap * 4)) / 3);
        $cellH = (int) (($gridHeight - ($gap * 4)) / 3);

        $slotNum = 1;
        for ($row = 0; $row < 3; $row++) {
            for ($col = 0; $col < 3; $col++) {
                $x1 = $gap + ($col * ($cellW + $gap));
                $y1 = $gridStartY + $gap + ($row * ($cellH + $gap));

                imagealphablending($img, true);
                imagerectangle($img, $x1 - 2, $y1 - 2, $x1 + $cellW + 2, $y1 + $cellH + 2, $goldMuted);

                imagealphablending($img, false);
                imagefilledrectangle($img, $x1, $y1, $x1 + $cellW, $y1 + $cellH, $transparent);

                $slotsData[] = [
                    'slot_number' => $slotNum++,
                    'x'           => $x1,
                    'y'           => $y1,
                    'width'       => $cellW,
                    'height'      => $cellH,
                ];
            }
        }

        $heroSize = 440;
        $heroX = (int) (($width - $heroSize) / 2);
        $heroY = (int) (($topHeight - $heroSize) / 2);

        imagealphablending($img, true);
        imagesetthickness($img, 2);
        imagerectangle($img, $heroX - 16, $heroY - 16, $heroX + $heroSize + 16, $heroY + $heroSize + 16, $goldMuted);
        imagerectangle($img, $heroX - 4, $heroY - 4, $heroX + $heroSize + 4, $heroY + $heroSize + 4, $goldBright);

        imagealphablending($img, false);
        imagefilledrectangle($img, $heroX, $heroY, $heroX + $heroSize, $heroY + $heroSize, $transparent);

        $slotsData[] = [
            'slot_number' => 10,
            'x'           => $heroX,
            'y'           => $heroY,
            'width'       => $heroSize,
            'height'      => $heroSize,
        ];

        $this->saveFrameAsset($img, 'frames/snaptic-royal-collage.png', [
            'name'          => 'Snaptic Royal Collage',
            'layout_type'   => 'Editorial 10-Grid',
            'slot_count'    => 10,
            'bg_color'      => '#4A0918',
            'text_color'    => '#FCF6EC',
            'canvas_width'  => $width,
            'canvas_height' => $height,
        ], $slotsData);
    }

    /**
     * 2. Snaptic Silver Lace (Twin Strip 3 Foto = 6 Slot, Bingkai Renda Perak)
     */
    private function buildSilverLace(): void
    {
        $width = 1200;
        $height = 1800;
        $img = $this->createTransparentCanvas($width, $height);

        $paperBase   = imagecolorallocate($img, 232, 233, 237);
        $laceWhite   = imagecolorallocate($img, 252, 252, 254);
        $laceShade   = imagecolorallocate($img, 184, 187, 196);
        $laceInner   = imagecolorallocate($img, 212, 214, 222);
        $inkCharcoal = imagecolorallocate($img, 58, 62, 70);
        $cutLine     = imagecolorallocate($img, 200, 202, 208);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);

        imagefilledrectangle($img, 0, 0, $width, $height, $paperBase);

        for ($i = 0; $i < 16000; $i++) {
            $nx = rand(0, $width - 1);
            $ny = rand(0, $height - 1);
            imagesetpixel($img, $nx, $ny, ($i % 2 === 0) ? $laceWhite : $laceInner);
        }

        imageline($img, 600, 0, 600, $height, $cutLine);

        $slotsData = [];
        $slotW = 470;
        $slotH = 470;
        $startYs = [65, 595, 1125];
        $colsX = [65, 665];

        $slotNum = 1;
        foreach ($colsX as $cx) {
            foreach ($startYs as $sy) {
                imagealphablending($img, true);
                imagesetthickness($img, 2);
                imagerectangle($img, $cx - 24, $sy - 24, $cx + $slotW + 24, $sy + $slotH + 24, $laceShade);
                imagerectangle($img, $cx - 16, $sy - 16, $cx + $slotW + 16, $sy + $slotH + 16, $laceWhite);

                for ($rx = $cx - 18; $rx <= $cx + $slotW + 18; $rx += 18) {
                    imagefilledellipse($img, $rx, $sy - 18, 18, 18, $laceWhite);
                    imageellipse($img, $rx, $sy - 18, 18, 18, $laceShade);
                    imagefilledellipse($img, $rx, $sy + $slotH + 18, 18, 18, $laceWhite);
                    imageellipse($img, $rx, $sy + $slotH + 18, 18, 18, $laceShade);
                }
                for ($ry = $sy - 18; $ry <= $sy + $slotH + 18; $ry += 18) {
                    imagefilledellipse($img, $cx - 18, $ry, 18, 18, $laceWhite);
                    imageellipse($img, $cx - 18, $ry, 18, 18, $laceShade);
                    imagefilledellipse($img, $cx + $slotW + 18, $ry, 18, 18, $laceWhite);
                    imageellipse($img, $cx + $slotW + 18, $ry, 18, 18, $laceShade);
                }

                foreach ([[$cx - 16, $sy - 16], [$cx + $slotW + 16, $sy - 16], [$cx - 16, $sy + $slotH + 16], [$cx + $slotW + 16, $sy + $slotH + 16]] as [$fx, $fy]) {
                    imagefilledellipse($img, $fx, $fy, 26, 26, $laceWhite);
                    imagefilledellipse($img, $fx, $fy, 10, 10, $laceShade);
                }

                imagealphablending($img, false);
                imagefilledrectangle($img, $cx, $sy, $cx + $slotW, $sy + $slotH, $transparent);

                $slotsData[] = [
                    'slot_number' => $slotNum++,
                    'x'           => $cx,
                    'y'           => $sy,
                    'width'       => $slotW,
                    'height'      => $slotH,
                ];
            }

            imagealphablending($img, true);
            $this->drawBoldString($img, $cx + 280, 505, 'Snaptic Atelier', $inkCharcoal, 1);
            $this->drawBoldString($img, $cx + 12, 1152, 'Memories in Lace', $inkCharcoal, 1);
            $this->drawBoldString($img, $cx + 165, 1685, 'S N A P T I C', $inkCharcoal, 2);
        }

        $this->saveFrameAsset($img, 'frames/snaptic-silver-lace.png', [
            'name'          => 'Snaptic Silver Lace',
            'layout_type'   => 'Twin Strip 6',
            'slot_count'    => 6,
            'bg_color'      => '#E8E9ED',
            'text_color'    => '#3A3E46',
            'canvas_width'  => $width,
            'canvas_height' => $height,
        ], $slotsData);
    }

    /**
     * 3. Snaptic Crimson Pop (Twin Strip 3 Foto = 6 Slot, Merah + Doodle Pop)
     */
    private function buildCrimsonPop(): void
    {
        $width = 1200;
        $height = 1800;
        $img = $this->createTransparentCanvas($width, $height);

        $crimson     = imagecolorallocate($img, 216, 20, 34);
        $crimsonEdge = imagecolorallocate($img, 168, 12, 24);
        $yellowPop   = imagecolorallocate($img, 255, 224, 48);
        $skyBlue     = imagecolorallocate($img, 128, 214, 255);
        $pinkHeart   = imagecolorallocate($img, 255, 146, 186);
        $cobaltBlue  = imagecolorallocate($img, 42, 74, 198);
        $whitePure   = imagecolorallocate($img, 255, 253, 248);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);

        imagefilledrectangle($img, 0, 0, $width, $height, $crimson);
        imageline($img, 600, 0, 600, $height, $crimsonEdge);

        $slotsData = [];
        $slotW = 490;
        $slotH = 490;
        $startYs = [55, 585, 1115];
        $colsX = [55, 655];

        $slotNum = 1;
        foreach ($colsX as $cx) {
            foreach ($startYs as $sy) {
                imagealphablending($img, false);
                imagefilledrectangle($img, $cx, $sy, $cx + $slotW, $sy + $slotH, $transparent);

                $slotsData[] = [
                    'slot_number' => $slotNum++,
                    'x'           => $cx,
                    'y'           => $sy,
                    'width'       => $slotW,
                    'height'      => $slotH,
                ];
            }

            imagealphablending($img, true);
            imagesetthickness($img, 5);

            // Gelombang biru kanan atas
            for ($rowW = 0; $rowW < 2; $rowW++) {
                $wy = 26 + ($rowW * 16);
                for ($w = 0; $w < 4; $w++) {
                    imagearc($img, $cx + $slotW - 72 + ($w * 20), $wy, 18, 16, 0, 180, $skyBlue);
                    imagearc($img, $cx + $slotW - 62 + ($w * 20), $wy, 18, 16, 180, 360, $skyBlue);
                }
            }

            // Bintang kuning kiri tengah
            $sx = $cx + 12;
            $syStar = 552;
            $starPts = [
                $sx, $syStar - 36,      $sx + 11, $syStar - 11,
                $sx + 38, $syStar - 11, $sx + 16, $syStar + 6,
                $sx + 25, $syStar + 34, $sx, $syStar + 17,
                $sx - 25, $syStar + 34, $sx - 16, $syStar + 6,
                $sx - 38, $syStar - 11, $sx - 11, $syStar - 11,
            ];
            imagepolygon($img, $starPts, 10, $yellowPop);

            // Awan biru kanan tengah
            $cloudX = $cx + $slotW - 42;
            $cloudY = 576;
            imagefilledellipse($img, $cloudX - 24, $cloudY + 4, 34, 24, $skyBlue);
            imagefilledellipse($img, $cloudX,      $cloudY - 2, 42, 30, $skyBlue);
            imagefilledellipse($img, $cloudX + 24, $cloudY + 4, 32, 22, $skyBlue);
            imagearc($img, $cloudX, $cloudY - 2, 44, 32, 180, 360, $whitePure);

            // Hati pink kiri bawah
            $hx = $cx + 34;
            $hy = 1094;
            imagefilledellipse($img, $hx - 11, $hy, 24, 24, $pinkHeart);
            imagefilledellipse($img, $hx + 11, $hy, 24, 24, $pinkHeart);
            imagefilledpolygon($img, [$hx - 23, $hy + 4, $hx + 23, $hy + 4, $hx, $hy + 28], 3, $pinkHeart);

            // Hashtag biru kanan bawah
            $px = $cx + $slotW - 24;
            $py = 1106;
            imageline($img, $px - 10, $py - 22, $px - 18, $py + 24, $cobaltBlue);
            imageline($img, $px + 10, $py - 22, $px + 2,  $py + 24, $cobaltBlue);
            imageline($img, $px - 26, $py - 8,  $px + 22, $py - 8,  $cobaltBlue);
            imageline($img, $px - 28, $py + 8,  $px + 20, $py + 8,  $cobaltBlue);

            // Pita & bunga kuning di bawah foto 3
            $rx = $cx + 34;
            $ry = 1602;
            imagefilledpolygon($img, [$rx, $ry, $rx - 22, $ry - 14, $rx - 22, $ry + 14], 3, $yellowPop);
            imagefilledpolygon($img, [$rx, $ry, $rx + 22, $ry - 14, $rx + 22, $ry + 14], 3, $yellowPop);
            imagefilledellipse($img, $rx, $ry, 12, 12, $whitePure);

            $flX = $cx + $slotW - 44;
            $flY = 1600;
            for ($a = 0; $a < 360; $a += 60) {
                $pxPet = $flX + (int) (cos(deg2rad($a)) * 16);
                $pyPet = $flY + (int) (sin(deg2rad($a)) * 16);
                imagefilledellipse($img, $pxPet, $pyPet, 18, 18, $yellowPop);
            }
            imagefilledellipse($img, $flX, $flY, 14, 14, $crimson);

            // Tulisan S N A P T I C
            $this->drawBoldString($img, $cx + 165, 1685, 'S N A P T I C', $whitePure, 2);
        }

        $this->saveFrameAsset($img, 'frames/snaptic-crimson-pop.png', [
            'name'          => 'Snaptic Crimson Pop',
            'layout_type'   => 'Twin Strip 6',
            'slot_count'    => 6,
            'bg_color'      => '#D81422',
            'text_color'    => '#FFFDF8',
            'canvas_width'  => $width,
            'canvas_height' => $height,
        ], $slotsData);
    }

    /**
     * 4. Snaptic Cinema Ticket (Twin Strip 3 Foto = 6 Slot, Tiket Royal Blue + Krem + SNAP WITH SNAPTIC)
     */
    private function buildCinemaTicket(): void
    {
        $width = 1200;
        $height = 1800;
        $img = $this->createTransparentCanvas($width, $height);

        $royalBlue   = imagecolorallocate($img, 24, 52, 138);
        $blueCut     = imagecolorallocate($img, 15, 34, 96);
        $ticketCream = imagecolorallocate($img, 243, 237, 226);
        $borderGray  = imagecolorallocate($img, 142, 134, 124);
        $inkBlack    = imagecolorallocate($img, 36, 34, 34);
        $crimsonText = imagecolorallocate($img, 178, 30, 42);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);

        imagefilledrectangle($img, 0, 0, $width, $height, $royalBlue);
        imageline($img, 600, 0, 600, $height, $blueCut);

        $slotsData = [];
        $colsX = [42, 642];
        $ticketW = 516;

        $slotNum = 1;
        foreach ($colsX as $tx) {
            imagealphablending($img, true);
            imagesetthickness($img, 2);

            imagefilledellipse($img, $tx + (int) ($ticketW / 2), 92, 230, 96, $ticketCream);
            imageellipse($img, $tx + (int) ($ticketW / 2), 92, 230, 96, $borderGray);

            imagefilledrectangle($img, $tx, 92, $tx + $ticketW, 1468, $ticketCream);
            imagerectangle($img, $tx + 12, 102, $tx + $ticketW - 12, 1456, $borderGray);

            $this->drawBoldString($img, $tx + 168, 72, 'Snaptic Movie', $crimsonText, 2);
            $this->drawBoldString($img, $tx + 216, 98, '*   *   *', $inkBlack, 1);

            imagerectangle($img, $tx + 24, 126, $tx + $ticketW - 24, 212, $borderGray);
            imageline($img, $tx + 248, 126, $tx + 248, 212, $borderGray);
            imageline($img, $tx + 374, 126, $tx + 374, 212, $borderGray);

            imagestring($img, 2, $tx + 72, 138, 'SUNDAY 31ST', $borderGray);
            $this->drawBoldString($img, $tx + 96, 166, '20.45', $crimsonText, 2);

            imagestring($img, 2, $tx + 294, 138, 'ROW', $borderGray);
            $this->drawBoldString($img, $tx + 296, 166, '02', $crimsonText, 2);

            imagestring($img, 2, $tx + 422, 138, 'SEAT', $borderGray);
            $this->drawBoldString($img, $tx + 426, 166, '13', $crimsonText, 2);

            $slotW = 444;
            $slotH = 388;
            $slotX = $tx + 36;
            $slotYs = [232, 638, 1044];

            foreach ($slotYs as $sy) {
                imagealphablending($img, true);
                imagerectangle($img, $slotX - 2, $sy - 2, $slotX + $slotW + 2, $sy + $slotH + 2, $inkBlack);

                imagealphablending($img, false);
                imagefilledrectangle($img, $slotX, $sy, $slotX + $slotW, $sy + $slotH, $transparent);

                $slotsData[] = [
                    'slot_number' => $slotNum++,
                    'x'           => $slotX,
                    'y'           => $sy,
                    'width'       => $slotW,
                    'height'      => $slotH,
                ];
            }

            imagealphablending($img, true);
            imagefilledrectangle($img, $tx - 8, 1486, $tx + $ticketW + 8, 1532, $ticketCream);
            imagerectangle($img, $tx - 8, 1486, $tx + $ticketW + 8, 1532, $borderGray);
            $this->drawBoldString($img, $tx + 42, 1501, 'THANK YOU  *  THANK YOU  *  THANK YOU', $inkBlack, 1);

            imagefilledrectangle($img, $tx, 1548, $tx + $ticketW, 1752, $ticketCream);
            imagerectangle($img, $tx + 14, 1562, $tx + $ticketW - 14, 1738, $borderGray);
            $this->drawBoldString($img, $tx + 196, 1595, 'SNAP WITH', $borderGray, 1);
            $this->drawBoldString($img, $tx + 135, 1640, '*   S N A P T I C   *', $crimsonText, 2);
        }

        $this->saveFrameAsset($img, 'frames/snaptic-cinema-ticket.png', [
            'name'          => 'Snaptic Cinema Ticket',
            'layout_type'   => 'Twin Strip 6',
            'slot_count'    => 6,
            'bg_color'      => '#18348A',
            'text_color'    => '#F3EDE2',
            'canvas_width'  => $width,
            'canvas_height' => $height,
        ], $slotsData);
    }

    /**
     * 5. Snaptic Captured with Love (Twin Strip 3 Foto Oval = 6 Slot, Burgundy + Klip + Barcode + SNAPTIC)
     */
    private function buildCapturedWithLove(): void
    {
        $width = 1200;
        $height = 1800;
        $img = $this->createTransparentCanvas($width, $height);

        $burgundy    = imagecolorallocate($img, 126, 16, 28);
        $burgundyDk  = imagecolorallocate($img, 92, 10, 20);
        $creamPaper  = imagecolorallocate($img, 249, 246, 242);
        $silverClip  = imagecolorallocate($img, 204, 208, 214);
        $clipDark    = imagecolorallocate($img, 108, 112, 120);
        $camBrown    = imagecolorallocate($img, 152, 106, 72);
        $inkBlack    = imagecolorallocate($img, 32, 30, 32);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);

        imagefilledrectangle($img, 0, 0, $width, $height, $burgundy);
        imageline($img, 600, 0, 600, $height, $burgundyDk);

        for ($sx = 24; $sx < $width; $sx += 48) {
            imagefilledellipse($img, $sx, 14, 48, 38, $creamPaper);
            imagefilledellipse($img, $sx, $height - 14, 48, 38, $creamPaper);
        }

        $slotsData = [];
        $colsX = [48, 648];
        $cardW = 504;

        $slotNum = 1;
        foreach ($colsX as $colIdx => $cx) {
            imagealphablending($img, true);

            $this->drawBoldString($img, $cx + 105, 68, 'Captured', $creamPaper, 2);
            $this->drawBoldString($img, $cx + 135, 104, 'with Love', $creamPaper, 2);
            imagefilledellipse($img, $cx + 84, 116, 16, 16, $creamPaper);

            imagefilledrectangle($img, $cx, 182, $cx + $cardW, 1368, $creamPaper);

            imagefilledellipse($img, $cx + $cardW - 56, 148, 60, 60, $silverClip);
            imagefilledellipse($img, $cx + $cardW - 56, 148, 22, 22, $burgundy);
            imagefilledrectangle($img, $cx + $cardW - 122, 170, $cx + $cardW + 6, 200, $clipDark);

            $snapTextX = ($colIdx === 0) ? $cx + 30 : $cx + $cardW - 96;
            $snapTextY = ($colIdx === 0) ? 204 : 582;
            $this->drawBoldString($img, $snapTextX, $snapTextY, 'Snap!', $clipDark, 1);

            $ovalW = 436;
            $ovalH = 338;
            $ovalX = $cx + 34;
            $ovalYs = [244, 614, 984];

            foreach ($ovalYs as $oy) {
                imagealphablending($img, false);
                imagefilledellipse($img, $ovalX + (int) ($ovalW / 2), $oy + (int) ($ovalH / 2), $ovalW, $ovalH, $transparent);

                imagealphablending($img, true);
                imagesetthickness($img, 2);
                imageellipse($img, $ovalX + (int) ($ovalW / 2), $oy + (int) ($ovalH / 2), $ovalW, $ovalH, $clipDark);

                $slotsData[] = [
                    'slot_number' => $slotNum++,
                    'x'           => $ovalX,
                    'y'           => $oy,
                    'width'       => $ovalW,
                    'height'      => $ovalH,
                ];
            }

            $cam1X = ($colIdx === 0) ? $cx + 10 : $cx + 22;
            $cam1Y = ($colIdx === 0) ? 568 : 210;
            imagefilledrectangle($img, $cam1X, $cam1Y, $cam1X + 60, $cam1Y + 40, $camBrown);
            imagefilledellipse($img, $cam1X + 30, $cam1Y + 20, 24, 24, $inkBlack);
            imagefilledellipse($img, $cam1X + 30, $cam1Y + 20, 10, 10, $silverClip);

            $cam2X = $cx + $cardW - 74;
            $cam2Y = ($colIdx === 0) ? 946 : 1310;
            imagefilledrectangle($img, $cam2X, $cam2Y, $cam2X + 60, $cam2Y + 40, $camBrown);
            imagefilledellipse($img, $cam2X + 30, $cam2Y + 20, 24, 24, $inkBlack);
            imagefilledellipse($img, $cam2X + 30, $cam2Y + 20, 10, 10, $silverClip);

            imagefilledrectangle($img, $cx, 1396, $cx + $cardW, 1618, $creamPaper);
            imagefilledellipse($img, $cx, 1396, 38, 38, $burgundy);
            imagefilledellipse($img, $cx + $cardW, 1396, 38, 38, $burgundy);
            imagefilledellipse($img, $cx, 1618, 38, 38, $burgundy);
            imagefilledellipse($img, $cx + $cardW, 1618, 38, 38, $burgundy);

            for ($bx = $cx + 62; $bx < $cx + $cardW - 62; $bx += 9) {
                $barW = ($bx % 18 === 0) ? 5 : 2;
                imagefilledrectangle($img, $bx, 1436, $bx + $barW, 1578, $inkBlack);
            }

            imagefilledellipse($img, $cx + $cardW - 42, 1656, 20, 20, $creamPaper);
            $this->drawBoldString($img, $cx + 165, 1682, 'S N A P T I C', $creamPaper, 2);
        }

        $this->saveFrameAsset($img, 'frames/snaptic-captured-love.png', [
            'name'          => 'Snaptic Captured with Love',
            'layout_type'   => 'Twin Oval 6',
            'slot_count'    => 6,
            'bg_color'      => '#7E101C',
            'text_color'    => '#F9F6F2',
            'canvas_width'  => $width,
            'canvas_height' => $height,
        ], $slotsData);
    }

    /**
     * 6. Snaptic Olive Sparkle (Twin Strip 4 Foto = 8 Slot, Hijau Olive + Bingkai Krem Bintang Sparkle)
     */
    private function buildOliveSparkle(): void
    {
        $width = 1200;
        $height = 1800;
        $img = $this->createTransparentCanvas($width, $height);

        $oliveGreen  = imagecolorallocate($img, 104, 114, 62);
        $oliveDark   = imagecolorallocate($img, 82, 90, 48);
        $creamBorder = imagecolorallocate($img, 245, 238, 220);
        $starDark    = imagecolorallocate($img, 48, 44, 38);
        $creamText   = imagecolorallocate($img, 250, 246, 236);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);

        imagefilledrectangle($img, 0, 0, $width, $height, $oliveGreen);
        imageline($img, 600, 0, 600, $height, $oliveDark);

        $slotsData = [];
        $colsX = [78, 678];
        $slotW = 444;
        $slotH = 342;
        $startYs = [62, 464, 866, 1268];

        $slotNum = 1;
        foreach ($colsX as $cx) {
            foreach ($startYs as $sy) {
                imagealphablending($img, true);

                $pad = 24;
                imagefilledrectangle($img, $cx - $pad, $sy - $pad, $cx + $slotW + $pad, $sy + $slotH + $pad, $creamBorder);

                for ($sx = $cx - 12; $sx <= $cx + $slotW + 12; $sx += 28) {
                    $this->drawFourPointStar($img, $sx, $sy - 12, 8, $starDark);
                    $this->drawFourPointStar($img, $sx, $sy + $slotH + 12, 8, $starDark);
                }
                for ($yy = $sy + 14; $yy <= $sy + $slotH - 14; $yy += 28) {
                    $this->drawFourPointStar($img, $cx - 12, $yy, 8, $starDark);
                    $this->drawFourPointStar($img, $cx + $slotW + 12, $yy, 8, $starDark);
                }

                imagealphablending($img, false);
                imagefilledrectangle($img, $cx, $sy, $cx + $slotW, $sy + $slotH, $transparent);

                $slotsData[] = [
                    'slot_number' => $slotNum++,
                    'x'           => $cx,
                    'y'           => $sy,
                    'width'       => $slotW,
                    'height'      => $slotH,
                ];
            }

            imagealphablending($img, true);
            $this->drawBoldString($img, $cx + 145, 1698, 'S N A P T I C', $creamText, 2);
        }

        $this->saveFrameAsset($img, 'frames/snaptic-olive-sparkle.png', [
            'name'          => 'Snaptic Olive Sparkle',
            'layout_type'   => 'Twin Strip 8',
            'slot_count'    => 8,
            'bg_color'      => '#68723E',
            'text_color'    => '#FAF6EC',
            'canvas_width'  => $width,
            'canvas_height' => $height,
        ], $slotsData);
    }

    /**
     * 7. Snaptic Pink Hearts & Bunny (Twin Strip 4 Foto = 8 Slot, Pink Hati Kecil + Stiker Kancing, Bintang, Kelinci)
     */
    private function buildPinkHeartsBunny(): void
    {
        $width = 1200;
        $height = 1800;
        $img = $this->createTransparentCanvas($width, $height);

        $pinkPastel  = imagecolorallocate($img, 248, 198, 214);
        $pinkCut     = imagecolorallocate($img, 224, 166, 186);
        $heartRed    = imagecolorallocate($img, 212, 34, 58);
        $buttonRed   = imagecolorallocate($img, 218, 28, 48);
        $buttonHole  = imagecolorallocate($img, 140, 14, 28);
        $starLime    = imagecolorallocate($img, 196, 218, 46);
        $starEye     = imagecolorallocate($img, 42, 42, 46);
        $bunnyCream  = imagecolorallocate($img, 252, 248, 238);
        $bunnyEarIn  = imagecolorallocate($img, 242, 164, 186);
        $whitePure   = imagecolorallocate($img, 255, 255, 255);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);

        imagefilledrectangle($img, 0, 0, $width, $height, $pinkPastel);

        for ($hy = 24; $hy < $height; $hy += 44) {
            $offsetX = (($hy / 44) % 2 === 0) ? 0 : 22;
            for ($hx = 22 + $offsetX; $hx < $width; $hx += 44) {
                $this->drawMiniHeart($img, $hx, $hy, 6, $heartRed);
            }
        }

        imageline($img, 600, 0, 600, $height, $pinkCut);

        $slotsData = [];
        $colsX = [68, 668];
        $slotW = 464;
        $slotH = 356;
        $startYs = [54, 456, 858, 1260];

        $slotNum = 1;
        foreach ($colsX as $cx) {
            foreach ($startYs as $sy) {
                imagealphablending($img, false);
                imagefilledrectangle($img, $cx, $sy, $cx + $slotW, $sy + $slotH, $transparent);

                $slotsData[] = [
                    'slot_number' => $slotNum++,
                    'x'           => $cx,
                    'y'           => $sy,
                    'width'       => $slotW,
                    'height'      => $slotH,
                ];
            }

            imagealphablending($img, true);

            // 1. Stiker kancing merah kiri atas foto 1
            $this->drawButtonSticker($img, $cx + 18, 86, 36, $buttonRed, $buttonHole, $whitePure);

            // 2. Stiker bintang hijau-kuning bermata kanan pertemuan foto 1 & 2
            $bx = $cx + $slotW - 14;
            $by = 434;
            $starPts = [
                $bx, $by - 42,      $bx + 13, $by - 13,
                $bx + 44, $by - 13, $bx + 19, $by + 7,
                $bx + 29, $by + 38, $bx, $by + 20,
                $bx - 29, $by + 38, $bx - 19, $by + 7,
                $bx - 44, $by - 13, $bx - 13, $by - 13,
            ];
            imagefilledpolygon($img, $starPts, 10, $starLime);
            imagefilledellipse($img, $bx - 9, $by - 2, 7, 10, $starEye);
            imagefilledellipse($img, $bx + 9, $by - 2, 7, 10, $starEye);

            // 3. Stiker kancing merah tengah
            $this->drawButtonSticker($img, $cx + $slotW - 42, 814, 30, $buttonRed, $buttonHole, $whitePure);
            $this->drawButtonSticker($img, $cx + 42, 1256, 30, $buttonRed, $buttonHole, $whitePure);

            // 4. Stiker kepala kelinci putih kiri bawah foto 4
            $rx = $cx + 26;
            $ry = 1576;
            imagefilledellipse($img, $rx - 14, $ry - 46, 22, 54, $bunnyCream);
            imagefilledellipse($img, $rx - 14, $ry - 46, 10, 36, $bunnyEarIn);
            imagefilledellipse($img, $rx + 16, $ry - 44, 22, 54, $bunnyCream);
            imagefilledellipse($img, $rx + 16, $ry - 44, 10, 36, $bunnyEarIn);
            imagefilledellipse($img, $rx, $ry, 64, 54, $bunnyCream);
            imagefilledellipse($img, $rx - 12, $ry - 4, 7, 9, $starEye);
            imagefilledellipse($img, $rx + 12, $ry - 4, 7, 9, $starEye);
            imagefilledellipse($img, $rx, $ry + 6, 8, 6, $bunnyEarIn);

            // 5. Stiker kancing merah besar kanan bawah foto 4
            $this->drawButtonSticker($img, $cx + $slotW - 22, 1594, 48, $buttonRed, $buttonHole, $whitePure);

            // Tulisan S N A P T I C
            $this->drawBoldString($img, $cx + 152, 1696, 'S N A P T I C', $heartRed, 2);
        }

        $this->saveFrameAsset($img, 'frames/snaptic-pink-hearts.png', [
            'name'          => 'Snaptic Pink Hearts & Bunny',
            'layout_type'   => 'Twin Strip 8',
            'slot_count'    => 8,
            'bg_color'      => '#F8C6D6',
            'text_color'    => '#D4223A',
            'canvas_width'  => $width,
            'canvas_height' => $height,
        ], $slotsData);
    }

    private function drawFourPointStar($img, int $cx, int $cy, int $radius, int $color): void
    {
        $inner = (int) max(2, $radius * 0.32);
        $pts = [
            $cx, $cy - $radius,
            $cx + $inner, $cy - $inner,
            $cx + $radius, $cy,
            $cx + $inner, $cy + $inner,
            $cx, $cy + $radius,
            $cx - $inner, $cy + $inner,
            $cx - $radius, $cy,
            $cx - $inner, $cy - $inner,
        ];
        imagefilledpolygon($img, $pts, 8, $color);
    }

    private function drawMiniHeart($img, int $cx, int $cy, int $size, int $color): void
    {
        imagefilledellipse($img, $cx - (int) ($size / 2), $cy, $size, $size, $color);
        imagefilledellipse($img, $cx + (int) ($size / 2), $cy, $size, $size, $color);
        imagefilledpolygon($img, [
            $cx - $size, $cy + 1,
            $cx + $size, $cy + 1,
            $cx, $cy + $size + 2,
        ], 3, $color);
    }

    private function drawButtonSticker($img, int $cx, int $cy, int $diam, int $bodyCol, int $holeCol, int $rimCol): void
    {
        imagefilledellipse($img, $cx, $cy, $diam, $diam, $bodyCol);
        imageellipse($img, $cx, $cy, $diam - 6, $diam - 6, $rimCol);
        $off = (int) max(4, $diam * 0.14);
        $hSize = (int) max(3, $diam * 0.11);
        imagefilledellipse($img, $cx - $off, $cy - $off, $hSize, $hSize, $holeCol);
        imagefilledellipse($img, $cx + $off, $cy - $off, $hSize, $hSize, $holeCol);
        imagefilledellipse($img, $cx - $off, $cy + $off, $hSize, $hSize, $holeCol);
        imagefilledellipse($img, $cx + $off, $cy + $off, $hSize, $hSize, $holeCol);
    }

    private function drawBoldString($img, int $x, int $y, string $text, int $color, int $weight = 1): void
    {
        for ($dx = 0; $dx <= $weight; $dx++) {
            for ($dy = 0; $dy <= $weight; $dy++) {
                imagestring($img, 5, $x + $dx, $y + $dy, $text, $color);
            }
        }
    }

    private function drawBoldStringUp($img, int $x, int $y, string $text, int $color, int $weight = 1): void
    {
        for ($dx = 0; $dx <= $weight; $dx++) {
            for ($dy = 0; $dy <= $weight; $dy++) {
                imagestringup($img, 5, $x + $dx, $y + $dy, $text, $color);
            }
        }
    }

    private function createTransparentCanvas(int $width, int $height)
    {
        $img = imagecreatetruecolor($width, $height);
        imagesavealpha($img, true);
        imagealphablending($img, false);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
        imagefill($img, 0, 0, $transparent);
        imagealphablending($img, true);

        return $img;
    }

    private function saveFrameAsset($img, string $storagePath, array $attributes, array $slotsData): void
    {
        ob_start();
        imagepng($img);
        $pngBinary = ob_get_clean();
        imagedestroy($img);

        Storage::disk('public')->put($storagePath, $pngBinary);

        $frame = Frame::updateOrCreate(
            ['name' => $attributes['name']],
            array_merge($attributes, [
                'overlay_image' => $storagePath,
                'is_active'     => true,
            ])
        );

        $frame->slots()->delete();
        $frame->slots()->createMany($slotsData);
    }

    private function buildSuperDenimY2K(): void
    {
        $width = 1200;
        $height = 1750;
        $img = $this->createTransparentCanvas($width, $height);

        $denimBase = imagecolorallocate($img, 50, 82, 126);
        $denimLight = imagecolorallocate($img, 84, 120, 168);
        $denimDark = imagecolorallocate($img, 32, 56, 92);
        $pinkFrame = imagecolorallocate($img, 253, 226, 232);
        $dotMaroon = imagecolorallocate($img, 132, 22, 68);
        $hotPink = imagecolorallocate($img, 236, 70, 148);
        $deepMagenta = imagecolorallocate($img, 142, 18, 76);
        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 20, 20, 26);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);

        imagefilledrectangle($img, 0, 0, $width, $height, $denimBase);
        for ($y = 0; $y < $height; $y += 3) {
            for ($x = ($y % 6); $x < $width; $x += 6) {
                imagesetpixel($img, $x, $y, $denimLight);
                if ($x + 2 < $width) imagesetpixel($img, $x + 2, $y + 1, $denimDark);
            }
        }
        imagesetthickness($img, 5);
        imagerectangle($img, 2, 2, $width - 3, $height - 3, $black);

        $slotsData = [];
        $frameX = 56;
        $frameW = $width - 112;
        $frameH = 310;
        $gapY = 26;
        $startY = 175;
        $pad = 24;

        for ($i = 0; $i < 4; $i++) {
            $fy = $startY + ($i * ($frameH + $gapY));
            imagefilledrectangle($img, $frameX, $fy, $frameX + $frameW, $fy + $frameH, $pinkFrame);
            for ($dx = $frameX + 12; $dx <= $frameX + $frameW - 12; $dx += 24) {
                imagefilledellipse($img, $dx, $fy + 12, 10, 10, $dotMaroon);
                imagefilledellipse($img, $dx, $fy + $frameH - 12, 10, 10, $dotMaroon);
            }
            for ($dy = $fy + 32; $dy <= $fy + $frameH - 32; $dy += 24) {
                imagefilledellipse($img, $frameX + 12, $dy, 10, 10, $dotMaroon);
                imagefilledellipse($img, $frameX + $frameW - 12, $dy, 10, 10, $dotMaroon);
            }

            $sx = $frameX + $pad;
            $sy = $fy + $pad;
            $sw = $frameW - ($pad * 2);
            $sh = $frameH - ($pad * 2);

            imagealphablending($img, false);
            imagefilledrectangle($img, $sx, $sy, $sx + $sw, $sy + $sh, $transparent);
            imagealphablending($img, true);

            $slotsData[] = ['slot_number' => $i + 1, 'x' => $sx, 'y' => $sy, 'width' => $sw, 'height' => $sh];
        }

        // Emblem SUPER tajam + Badge SNAPBOX Y2K
        imagefilledellipse($img, 195, 92, 286, 108, $white);
        imagefilledellipse($img, 195, 92, 272, 94, $hotPink);
        imagefilledellipse($img, 195, 92, 254, 78, $deepMagenta);
        $this->drawCrispText($img, 195, 74, 'SUPER', $white, 5, 4);

        imagefilledrectangle($img, 360, 62, 544, 120, $pinkFrame);
        imagesetthickness($img, 3);
        imagerectangle($img, 360, 62, 544, 120, $deepMagenta);
        $this->drawCrispText($img, 452, 74, 'SNAPBOX', $deepMagenta, 2, 3);
        $this->drawCrispText($img, 452, 98, 'Y2K 2026', $hotPink, 2, 2);

        // Bintang Y2K berlapis
        $this->drawFiveStar($img, 515, 495, 86, $white);
        $this->drawFiveStar($img, 515, 495, 78, $hotPink);
        $this->drawFiveStar($img, 515, 495, 48, $pinkFrame);
        $this->drawFiveStar($img, 515, 495, 24, $hotPink);

        // Stiker HP Flip kiri tengah
        imagefilledrectangle($img, 34, 725, 118, 875, $hotPink);
        imagesetthickness($img, 3);
        imagerectangle($img, 34, 725, 118, 875, $black);
        imagefilledrectangle($img, 46, 740, 106, 792, $black);
        $this->drawCrispText($img, 76, 758, 'Y2K', $white, 2, 2);

        // Kacamata Y2K bawah
        imagefilledellipse($img, 385, 1165, 72, 42, $white);
        imagefilledellipse($img, 455, 1165, 72, 42, $white);
        imagefilledellipse($img, 385, 1165, 64, 34, $hotPink);
        imagefilledellipse($img, 455, 1165, 64, 34, $hotPink);
        imagefilledellipse($img, 385, 1165, 46, 22, $black);
        imagefilledellipse($img, 455, 1165, 46, 22, $black);
        imagefilledrectangle($img, 412, 1158, 428, 1164, $hotPink);

        // Footer SNAPBOX resmi tajam
        imagefilledrectangle($img, 120, 1546, 480, 1608, $deepMagenta);
        imagesetthickness($img, 3);
        imagerectangle($img, 120, 1546, 480, 1608, $pinkFrame);
        $this->drawCrispText($img, 300, 1564, 'SNAPBOX  â€¢  2026', $white, 3, 3);

        $this->saveFrameAsset($img, 'frames/super-denim-y2k.png', [
            'name'          => 'Super Denim Y2K',
            'layout_type'   => 'Twin Strip 8',
            'slot_count'    => 4,
            'bg_color'      => '#32527E',
            'text_color'    => '#FFFFFF',
            'canvas_width'  => $width,
            'canvas_height' => $height,
        ], $slotsData);
    }

    private function buildBarbieHgnDenim(): void
    {
        $width = 1200;
        $height = 1750;
        $img = $this->createTransparentCanvas($width, $height);

        $denimBase = imagecolorallocate($img, 62, 104, 156);
        $denimLight = imagecolorallocate($img, 102, 146, 198);
        $denimDark = imagecolorallocate($img, 42, 76, 120);
        $magentaFrame = imagecolorallocate($img, 178, 32, 86);
        $softPinkFrame = imagecolorallocate($img, 253, 214, 224);
        $hotPink = imagecolorallocate($img, 236, 68, 146);
        $deepPink = imagecolorallocate($img, 196, 38, 110);
        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 24, 24, 30);
        $silver = imagecolorallocate($img, 214, 218, 228);
        $darkSilver = imagecolorallocate($img, 148, 154, 168);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);

        imagefilledrectangle($img, 0, 0, $width, $height, $denimBase);
        for ($y = 0; $y < $height; $y += 4) {
            for ($x = ($y % 8); $x < $width; $x += 8) {
                imagesetpixel($img, $x, $y, $denimLight);
                if ($x + 3 < $width) imagesetpixel($img, $x + 3, $y + 1, $denimDark);
            }
        }
        imagesetthickness($img, 5);
        imagerectangle($img, 2, 2, $width - 3, $height - 3, $black);

        $slotsData = [];
        $slotNum = 1;
        $colXs = [48, 622];
        $frameW = 530;
        $frameH = 365;
        $gapY = 34;
        $startY = 115;
        $pad = 24;

        for ($col = 0; $col < 2; $col++) {
            for ($row = 0; $row < 4; $row++) {
                $fx = $colXs[$col];
                $fy = $startY + ($row * ($frameH + $gapY));
                $isMagenta = (($col + $row) % 2 === 0);
                $bgCol = $isMagenta ? $magentaFrame : $softPinkFrame;
                $dotCol = $isMagenta ? $white : $magentaFrame;

                imagefilledrectangle($img, $fx, $fy, $fx + $frameW, $fy + $frameH, $bgCol);
                for ($dx = $fx + 14; $dx <= $fx + $frameW - 14; $dx += 26) {
                    imagefilledellipse($img, $dx, $fy + 12, 10, 10, $dotCol);
                    imagefilledellipse($img, $dx, $fy + $frameH - 12, 10, 10, $dotCol);
                }
                for ($dy = $fy + 34; $dy <= $fy + $frameH - 34; $dy += 26) {
                    imagefilledellipse($img, $fx + 12, $dy, 10, 10, $dotCol);
                    imagefilledellipse($img, $fx + $frameW - 12, $dy, 10, 10, $dotCol);
                }

                $sx = $fx + $pad;
                $sy = $fy + $pad;
                $sw = $frameW - ($pad * 2);
                $sh = $frameH - ($pad * 2);

                imagealphablending($img, false);
                imagefilledrectangle($img, $sx, $sy, $sx + $sw, $sy + $sh, $transparent);
                imagealphablending($img, true);

                $slotsData[] = ['slot_number' => $slotNum++, 'x' => $sx, 'y' => $sy, 'width' => $sw, 'height' => $sh];
            }
        }

        // Bola biliar 8 pink + Header BARBIE
        imagefilledellipse($img, 600, 68, 110, 110, $white);
        imagefilledellipse($img, 600, 68, 102, 102, $hotPink);
        imagefilledellipse($img, 600, 68, 46, 46, $white);
        $this->drawCrispText($img, 600, 50, '8', $black, 4, 3);

        foreach ([313, 887] as $cx) {
            imagefilledellipse($img, $cx, 66, 290, 80, $white);
            imagefilledellipse($img, $cx, 66, 274, 66, $hotPink);
            $this->drawCrispText($img, $cx, 48, 'BARBIE', $white, 4, 4);
        }

        // Kamera digital pink kiri atas
        imagefilledrectangle($img, 24, 435, 168, 522, $softPinkFrame);
        imagesetthickness($img, 3);
        imagerectangle($img, 24, 435, 168, 522, $hotPink);
        imagefilledellipse($img, 112, 478, 66, 66, $silver);
        imagefilledellipse($img, 112, 478, 44, 44, $black);
        imagefilledrectangle($img, 36, 448, 66, 464, $white);

        // HP flip pink kanan atas
        imagefilledrectangle($img, 1068, 315, 1172, 495, $softPinkFrame);
        imagerectangle($img, 1068, 315, 1172, 495, $hotPink);
        imagefilledrectangle($img, 1082, 330, 1158, 392, $hotPink);
        $this->drawCrispText($img, 1120, 352, 'Y2K', $white, 2, 2);

        // Bintang berlapis besar
        $this->drawFiveStar($img, 600, 475, 128, $white);
        $this->drawFiveStar($img, 600, 475, 120, $hotPink);
        $this->drawFiveStar($img, 600, 475, 78, $softPinkFrame);
        $this->drawFiveStar($img, 600, 475, 40, $hotPink);

        $this->drawFiveStar($img, 600, 1665, 122, $white);
        $this->drawFiveStar($img, 600, 1665, 114, $hotPink);
        $this->drawFiveStar($img, 600, 1665, 74, $softPinkFrame);
        $this->drawFiveStar($img, 600, 1665, 36, $hotPink);

        // Badge HGN 2026
        foreach ([[315, 875], [635, 915]] as [$hx, $hy]) {
            imagefilledrectangle($img, $hx, $hy, $hx + 250, $hy + 58, $white);
            imagefilledrectangle($img, $hx + 4, $hy + 4, $hx + 246, $hy + 54, $hotPink);
            $this->drawCrispText($img, $hx + 125, $hy + 17, 'HGN 2026', $white, 3, 3);
        }

        // Badge ICONIC & Bola Disko
        imagefilledellipse($img, 510, 1300, 185, 114, $white);
        imagefilledellipse($img, 510, 1300, 171, 100, $hotPink);
        $this->drawCrispText($img, 510, 1286, 'ICONIC', $white, 3, 3);
        imagefilledellipse($img, 665, 1265, 96, 96, $silver);

        // Keping CD dengan teks SNAPBOX
        foreach ([78, 1122] as $cdx) {
            imagefilledellipse($img, $cdx, 1685, 114, 114, $softPinkFrame);
            imagefilledellipse($img, $cdx, 1685, 36, 36, $white);
            imagefilledellipse($img, $cdx, 1685, 14, 14, $black);
        }

        // Footer SNAPBOX STUDIO tajam
        foreach ([313, 887] as $fx) {
            imagefilledrectangle($img, $fx - 150, 1682, $fx + 150, 1732, $magentaFrame);
            imagesetthickness($img, 3);
            imagerectangle($img, $fx - 150, 1682, $fx + 150, 1732, $white);
            $this->drawCrispText($img, $fx, 1696, 'SNAPBOX STUDIO', $white, 2, 3);
        }

        $this->saveFrameAsset($img, 'frames/barbie-hgn-2026-denim.png', [
            'name'          => 'Barbie HGN 2026 Denim',
            'layout_type'   => 'Twin Strip 8',
            'slot_count'    => 8,
            'bg_color'      => '#3E689C',
            'text_color'    => '#FFFFFF',
            'canvas_width'  => $width,
            'canvas_height' => $height,
        ], $slotsData);
    }

    private function buildGinghamBearTeacher(): void
    {
        $width = 1200;
        $height = 1750;
        $img = $this->createTransparentCanvas($width, $height);

        $cream = imagecolorallocate($img, 246, 238, 224);
        $tan = imagecolorallocate($img, 178, 144, 112);
        $brownDark = imagecolorallocate($img, 86, 52, 34);
        $maroon = imagecolorallocate($img, 124, 34, 42);
        $skyBlue = imagecolorallocate($img, 178, 224, 240);
        $limeGreen = imagecolorallocate($img, 198, 232, 94);
        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 28, 24, 20);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);

        $cell = 50;
        for ($y = 0; $y < $height; $y += $cell) {
            for ($x = 0; $x < $width; $x += $cell) {
                $rEven = (($y / $cell) % 2 === 0);
                $cEven = (($x / $cell) % 2 === 0);
                $col = ($rEven && $cEven) ? $cream : (($rEven || $cEven) ? $tan : $brownDark);
                imagefilledrectangle($img, $x, $y, $x + $cell, $y + $cell, $col);
            }
        }
        imagesetthickness($img, 5);
        imagerectangle($img, 2, 2, $width - 3, $height - 3, $black);

        $slotsData = [];
        $slotNum = 1;
        $colXs = [48, 622];
        $sw = 526;
        $sh = 355;
        $gapY = 30;
        $startY = 44;

        for ($col = 0; $col < 2; $col++) {
            for ($row = 0; $row < 4; $row++) {
                $sx = $colXs[$col];
                $sy = $startY + ($row * ($sh + $gapY));

                imagealphablending($img, false);
                imagefilledrectangle($img, $sx, $sy, $sx + $sw, $sy + $sh, $transparent);
                imagealphablending($img, true);

                $slotsData[] = ['slot_number' => $slotNum++, 'x' => $sx, 'y' => $sy, 'width' => $sw, 'height' => $sh];
            }
        }

        // Stiker beruang
        foreach ([[72, 385], [1120, 1215]] as [$bx, $by]) {
            imagefilledellipse($img, $bx - 24, $by - 28, 26, 26, $brownDark);
            imagefilledellipse($img, $bx + 24, $by - 28, 26, 26, $brownDark);
            imagefilledellipse($img, $bx, $by, 68, 62, $brownDark);
            imagefilledellipse($img, $bx, $by + 4, 46, 42, $cream);
            imagefilledellipse($img, $bx - 10, $by, 7, 7, $black);
            imagefilledellipse($img, $bx + 10, $by, 7, 7, $black);
            imagefilledrectangle($img, $bx - 24, $by + 30, $bx + 24, $by + 78, $black);
        }

        // Stiker tajam
        imagefilledrectangle($img, 48, 762, 330, 818, $white);
        imagesetthickness($img, 3);
        imagerectangle($img, 48, 762, 330, 818, $brownDark);
        $this->drawCrispText($img, 189, 779, 'BEST TEACHER', $maroon, 2, 3);

        imagefilledrectangle($img, 855, 382, 1148, 438, $maroon);
        imagerectangle($img, 855, 382, 1148, 438, $cream);
        $this->drawCrispText($img, 1001, 399, 'CORE MEMORY', $white, 2, 3);

        // Label tag bawah kiri
        $tagsLeft = [
            [48, 1525, $skyBlue, $black, 'HAPPY'],
            [125, 1568, $limeGreen, $black, 'TEACHER'],
            [185, 1615, $brownDark, $white, 'DAY'],
            [295, 1626, $cream, $brownDark, '2026!'],
        ];
        foreach ($tagsLeft as [$tx, $ty, $bg, $fg, $txt]) {
            imagefilledrectangle($img, $tx, $ty, $tx + 165, $ty + 48, $bg);
            imagerectangle($img, $tx, $ty, $tx + 165, $ty + 48, $brownDark);
            $this->drawCrispText($img, $tx + 82, $ty + 14, $txt, $fg, 2, 2);
        }

        // Label tag bawah kanan
        $tagsRight = [
            [622, 1525, $skyBlue, $black, 'SNAPBOX'],
            [705, 1568, $limeGreen, $black, 'BOOTH'],
            [765, 1615, $brownDark, $white, 'HGN'],
            [875, 1626, $cream, $brownDark, '2026!'],
        ];
        foreach ($tagsRight as [$tx, $ty, $bg, $fg, $txt]) {
            imagefilledrectangle($img, $tx, $ty, $tx + 165, $ty + 48, $bg);
            imagerectangle($img, $tx, $ty, $tx + 165, $ty + 48, $brownDark);
            $this->drawCrispText($img, $tx + 82, $ty + 14, $txt, $fg, 2, 2);
        }

        // Footer SNAPBOX resmi
        imagefilledrectangle($img, 420, 1684, 780, 1732, $brownDark);
        imagerectangle($img, 420, 1684, 780, 1732, $cream);
        $this->drawCrispText($img, 600, 1697, 'SNAPBOX PHOTOBOOTH', $cream, 2, 3);

        $this->drawFiveStar($img, 515, 1575, 58, $skyBlue);
        $this->drawFiveStar($img, 1110, 1575, 58, $maroon);

        $this->saveFrameAsset($img, 'frames/gingham-bear-teacher-2026.png', [
            'name'          => 'Gingham Bear Teacher Day 2026',
            'layout_type'   => 'Twin Strip 8',
            'slot_count'    => 8,
            'bg_color'      => '#B29070',
            'text_color'    => '#563422',
            'canvas_width'  => $width,
            'canvas_height' => $height,
        ], $slotsData);
    }

    private function buildRetroWindowCollage(): void
    {
        $width = 1200;
        $height = 1750;
        $img = $this->createTransparentCanvas($width, $height);

        $brownWall = imagecolorallocate($img, 84, 46, 22);
        $goldDiamond = imagecolorallocate($img, 152, 102, 54);
        $curtainCream = imagecolorallocate($img, 232, 214, 188);
        $curtainShadow = imagecolorallocate($img, 196, 174, 144);
        $vinylBlack = imagecolorallocate($img, 20, 20, 22);
        $amber = imagecolorallocate($img, 212, 144, 58);
        $silver = imagecolorallocate($img, 205, 208, 214);
        $hotPink = imagecolorallocate($img, 236, 62, 146);
        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 18, 18, 20);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);

        imagefilledrectangle($img, 0, 0, $width, $height, $brownWall);
        for ($y = 25; $y < $height; $y += 45) {
            for ($x = 25; $x < $width; $x += 45) {
                imagefilledellipse($img, $x, $y, 12, 12, $goldDiamond);
            }
        }

        imagefilledrectangle($img, 25, 25, 750, $height - 25, $curtainCream);
        for ($cx = 30; $cx <= 740; $cx += 36) {
            imageline($img, $cx, 25, $cx, $height - 25, $curtainShadow);
        }
        imagesetthickness($img, 5);
        imagerectangle($img, 2, 2, $width - 3, $height - 3, $black);

        // Bar judul retro OS atas
        imagefilledrectangle($img, 185, 48, 725, 106, $brownWall);
        imagesetthickness($img, 3);
        imagerectangle($img, 185, 48, 725, 106, $black);
        $this->drawCrispText($img, 455, 65, 'SNAPBOX RETRO.EXE', $curtainCream, 3, 3);

        $slotsData = [];
        $sx = 68;
        $sw = 560;
        $sh = 335;
        $gapY = 24;
        $startY = 145;

        for ($i = 0; $i < 4; $i++) {
            $sy = $startY + ($i * ($sh + $gapY));
            imagerectangle($img, $sx - 4, $sy - 4, $sx + $sw + 4, $sy + $sh + 4, $curtainShadow);

            imagealphablending($img, false);
            imagefilledrectangle($img, $sx, $sy, $sx + $sw, $sy + $sh, $transparent);
            imagealphablending($img, true);

            $slotsData[] = ['slot_number' => $i + 1, 'x' => $sx, 'y' => $sy, 'width' => $sw, 'height' => $sh];
        }

        imagefilledellipse($img, 65, 95, 310, 310, $vinylBlack);
        imagefilledellipse($img, 65, 95, 105, 105, $amber);
        imagefilledellipse($img, 65, 95, 22, 22, $white);

        $this->drawFiveStar($img, 610, 165, 110, $curtainShadow);
        imagefilledellipse($img, 1110, 125, 150, 150, $silver);

        imagefilledrectangle($img, 940, 620, 1185, 795, $silver);
        imagerectangle($img, 940, 620, 1185, 795, $black);
        imagefilledellipse($img, 1085, 710, 125, 125, $black);
        imagefilledellipse($img, 1085, 710, 82, 82, $silver);
        imagefilledellipse($img, 1085, 710, 52, 52, $black);
        imagesetthickness($img, 5);
        imageline($img, 995, 655, 1025, 675, $hotPink);
        imageline($img, 1005, 765, 1035, 745, $hotPink);

        imagefilledrectangle($img, 935, 1260, 1185, 1465, $amber);
        imagerectangle($img, 935, 1260, 1185, 1465, $white);
        imagefilledrectangle($img, 975, 1305, 1145, 1385, $brownWall);
        imagefilledellipse($img, 1020, 1345, 42, 42, $white);
        imagefilledellipse($img, 1100, 1345, 42, 42, $white);

        // Tombol Windows "START â€¢ SNAPBOX" di bawah
        imagefilledrectangle($img, 370, 1522, 800, 1598, $silver);
        imagesetthickness($img, 4);
        imagerectangle($img, 370, 1522, 800, 1598, $black);
        $this->drawCrispText($img, 585, 1546, 'START  â€¢  SNAPBOX', $black, 3, 3);

        $this->saveFrameAsset($img, 'frames/retro-window-collage.png', [
            'name'          => 'Retro Window Collage',
            'layout_type'   => 'Collage Strip 4',
            'slot_count'    => 4,
            'bg_color'      => '#542E16',
            'text_color'    => '#FFFFFF',
            'canvas_width'  => $width,
            'canvas_height' => $height,
        ], $slotsData);
    }

    private function buildKkStudioNavyLace(): void
    {
        $width = 1200;
        $height = 1750;
        $img = $this->createTransparentCanvas($width, $height);

        $navyBase = imagecolorallocate($img, 18, 34, 58);
        $navyLight = imagecolorallocate($img, 36, 58, 92);
        $creamCard = imagecolorallocate($img, 245, 236, 206);
        $laceWhite = imagecolorallocate($img, 238, 242, 248);
        $darkStar = imagecolorallocate($img, 32, 28, 24);
        $black = imagecolorallocate($img, 14, 18, 26);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);

        imagefilledrectangle($img, 0, 0, $width, $height, $navyBase);
        for ($y = 0; $y < $height; $y += 4) {
            for ($x = ($y % 8); $x < $width; $x += 8) {
                imagesetpixel($img, $x, $y, $navyLight);
            }
        }
        imagesetthickness($img, 5);
        imagerectangle($img, 2, 2, $width - 3, $height - 3, $black);

        foreach ([210, 810] as $lx) {
            imagefilledrectangle($img, $lx - 42, 0, $lx + 42, $height, $laceWhite);
            for ($ly = 16; $ly < $height; $ly += 34) {
                imagefilledellipse($img, $lx - 46, $ly, 18, 18, $laceWhite);
                imagefilledellipse($img, $lx + 46, $ly, 18, 18, $laceWhite);
                imagefilledellipse($img, $lx, $ly, 12, 12, $navyBase);
            }
        }
        for ($dy = 115; $dy < $height - 80; $dy += 65) {
            foreach ([360, 445, 535, 960, 1045, 1135] as $px) {
                imagefilledellipse($img, $px, $dy, 12, 12, $creamCard);
            }
        }

        // Header SNAPBOX tajam di atas tiap strip
        foreach ([425, 1025] as $hx) {
            imagefilledrectangle($img, $hx - 125, 24, $hx + 125, 76, $creamCard);
            imagesetthickness($img, 3);
            imagerectangle($img, $hx - 125, 24, $hx + 125, 76, $navyBase);
            $this->drawCrispText($img, $hx, 38, 'SNAPBOX', $navyBase, 3, 3);
        }

        $slotsData = [];
        $slotNum = 1;
        $colXs = [54, 654];
        $frameW = 492;
        $frameH = 350;
        $gapY = 34;
        $startY = 98;
        $pad = 26;

        for ($col = 0; $col < 2; $col++) {
            for ($row = 0; $row < 4; $row++) {
                $fx = $colXs[$col];
                $fy = $startY + ($row * ($frameH + $gapY));

                imagefilledrectangle($img, $fx, $fy, $fx + $frameW, $fy + $frameH, $creamCard);
                for ($dx = $fx + 16; $dx <= $fx + $frameW - 16; $dx += 34) {
                    $this->drawSparkle($img, $dx, $fy + 13, 8, $darkStar);
                    $this->drawSparkle($img, $dx, $fy + $frameH - 13, 8, $darkStar);
                }
                for ($dy = $fy + 38; $dy <= $fy + $frameH - 38; $dy += 34) {
                    $this->drawSparkle($img, $fx + 13, $dy, 8, $darkStar);
                    $this->drawSparkle($img, $fx + $frameW - 13, $dy, 8, $darkStar);
                }

                $sx = $fx + $pad;
                $sy = $fy + $pad;
                $sw = $frameW - ($pad * 2);
                $sh = $frameH - ($pad * 2);

                imagealphablending($img, false);
                imagefilledrectangle($img, $sx, $sy, $sx + $sw, $sy + $sh, $transparent);
                imagealphablending($img, true);

                $slotsData[] = ['slot_number' => $slotNum++, 'x' => $sx, 'y' => $sy, 'width' => $sw, 'height' => $sh];
            }
        }

        // Footer SNAPBOX LACE 2026
        foreach ([300, 900] as $fx) {
            imagefilledrectangle($img, $fx - 175, 1662, $fx + 175, 1714, $navyBase);
            imagesetthickness($img, 3);
            imagerectangle($img, $fx - 175, 1662, $fx + 175, 1714, $creamCard);
            $this->drawCrispText($img, $fx, 1677, 'SNAPBOX  â€¢  LACE 2026', $creamCard, 2, 3);
        }

        $this->saveFrameAsset($img, 'frames/kk-studio-navy-lace.png', [
            'name'          => 'Snapbox Navy Lace',
            'layout_type'   => 'Twin Strip 8',
            'slot_count'    => 8,
            'bg_color'      => '#12223A',
            'text_color'    => '#F5ECCE',
            'canvas_width'  => $width,
            'canvas_height' => $height,
        ], $slotsData);
    }

    private function buildBestFriendsPinkGingham(): void
    {
        $width = 1200;
        $height = 1750;
        $img = $this->createTransparentCanvas($width, $height);

        $white = imagecolorallocate($img, 255, 255, 255);
        $pinkLight = imagecolorallocate($img, 252, 224, 232);
        $pinkMid = imagecolorallocate($img, 246, 196, 212);
        $hotPink = imagecolorallocate($img, 238, 86, 148);
        $crimson = imagecolorallocate($img, 186, 36, 86);
        $polaroid = imagecolorallocate($img, 248, 246, 246);
        $black = imagecolorallocate($img, 24, 24, 28);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);

        $cell = 50;
        for ($y = 0; $y < $height; $y += $cell) {
            for ($x = 0; $x < $width; $x += $cell) {
                $rEven = (($y / $cell) % 2 === 0);
                $cEven = (($x / $cell) % 2 === 0);
                $col = ($rEven && $cEven) ? $white : (($rEven || $cEven) ? $pinkLight : $pinkMid);
                imagefilledrectangle($img, $x, $y, $x + $cell, $y + $cell, $col);
            }
        }
        imagesetthickness($img, 5);
        imagerectangle($img, 2, 2, $width - 3, $height - 3, $black);
        imageline($img, 600, 0, 600, $height, $white);

        $slotsData = [];
        $slotNum = 1;

        for ($col = 0; $col < 2; $col++) {
            $offsetX = $col * 600;
            $centerX = $offsetX + 300;

            // Header BEST FRIENDS tajam
            imagefilledellipse($img, $centerX, 112, 310, 74, $white);
            imagefilledellipse($img, $centerX, 112, 294, 60, $hotPink);
            $this->drawCrispText($img, $centerX, 96, 'BEST', $white, 4, 3);

            imagefilledellipse($img, $centerX, 194, 440, 82, $white);
            imagefilledellipse($img, $centerX, 194, 422, 66, $hotPink);
            $this->drawCrispText($img, $centerX, 178, 'FRIENDS', $white, 4, 3);

            $slotYs = [295, 765, 1225];
            $sw = 390;
            $sh = 390;
            $sx = $offsetX + 105;

            for ($row = 0; $row < 3; $row++) {
                $sy = $slotYs[$row];
                imagefilledrectangle($img, $sx - 18, $sy - 18, $sx + $sw + 18, $sy + $sh + 42, $polaroid);
                imagerectangle($img, $sx - 18, $sy - 18, $sx + $sw + 18, $sy + $sh + 42, $pinkMid);

                imagealphablending($img, false);
                imagefilledrectangle($img, $sx, $sy, $sx + $sw, $sy + $sh, $transparent);
                imagealphablending($img, true);

                $slotsData[] = ['slot_number' => $slotNum++, 'x' => $sx, 'y' => $sy, 'width' => $sw, 'height' => $sh];
            }

            // Bunga Smiley Daisy
            $fx = $offsetX + 125;
            $fy = 700;
            for ($a = 0; $a < 360; $a += 30) {
                $px = (int) ($fx + cos(deg2rad($a)) * 42);
                $py = (int) ($fy + sin(deg2rad($a)) * 42);
                imagefilledellipse($img, $px, $py, 26, 26, $crimson);
                imagefilledellipse($img, $px, $py, 20, 20, $white);
            }
            imagefilledellipse($img, $fx, $fy, 58, 58, $pinkLight);
            imagefilledellipse($img, $fx - 10, $fy - 6, 6, 8, $crimson);
            imagefilledellipse($img, $fx + 10, $fy - 6, 6, 8, $crimson);
            imagearc($img, $fx, $fy + 4, 28, 20, 15, 165, $crimson);

            // Petir Pink Kanan Bawah
            $lx = $offsetX + 495;
            $ly = 1150;
            imagefilledpolygon($img, [$lx, $ly, $lx + 42, $ly, $lx + 24, $ly + 52, $lx + 46, $ly + 52, $lx + 8, $ly + 125, $lx + 16, $ly + 68, $lx - 6, $ly + 68], 7, $hotPink);

            // Badge SMILE! & Footer SNAPBOX STUDIO
            imagefilledrectangle($img, $offsetX + 52, 1562, $offsetX + 255, 1620, $white);
            imagesetthickness($img, 3);
            imagerectangle($img, $offsetX + 52, 1562, $offsetX + 255, 1620, $hotPink);
            $this->drawCrispText($img, $offsetX + 153, 1579, 'SMILE!', $hotPink, 3, 3);

            imagefilledrectangle($img, $centerX - 165, 1666, $centerX + 165, 1718, $hotPink);
            imagerectangle($img, $centerX - 165, 1666, $centerX + 165, 1718, $white);
            $this->drawCrispText($img, $centerX, 1681, 'SNAPBOX STUDIO', $white, 2, 3);
        }

        $this->saveFrameAsset($img, 'frames/best-friends-pink-gingham.png', [
            'name'          => 'Best Friends Pink Gingham',
            'layout_type'   => 'Twin Strip 6',
            'slot_count'    => 6,
            'bg_color'      => '#FCE0E8',
            'text_color'    => '#EE5694',
            'canvas_width'  => $width,
            'canvas_height' => $height,
        ], $slotsData);
    }

    private function buildReceiptTwinStrip(): void
    {
        $width = 1200;
        $height = 1750;
        $img = $this->createTransparentCanvas($width, $height);

        $paperWhite = imagecolorallocate($img, 252, 252, 252);
        $inkBlack = imagecolorallocate($img, 24, 24, 28);
        $lineGray = imagecolorallocate($img, 155, 158, 165);
        $borderGray = imagecolorallocate($img, 185, 188, 194);
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);

        imagefilledrectangle($img, 0, 0, $width, $height, $paperWhite);
        imagesetthickness($img, 2);
        imageline($img, 600, 0, 600, $height, $borderGray);

        $slotsData = [];
        $slotNum = 1;

        for ($col = 0; $col < 2; $col++) {
            $offsetX = $col * 600;
            $centerX = $offsetX + 300;

            // Header: + R E C E I P T + tajam
            $this->drawSparkle($img, $offsetX + 95, 86, 12, $inkBlack);
            $this->drawCrispText($img, $centerX, 68, 'R E C E I P T', $inkBlack, 4, 4);
            $this->drawSparkle($img, $offsetX + 505, 86, 12, $inkBlack);

            imagesetthickness($img, 2);
            imageline($img, $offsetX + 44, 126, $offsetX + 556, 126, $lineGray);
            imageline($img, $offsetX + 44, 132, $offsetX + 556, 132, $lineGray);
            $this->drawCrispText($img, $centerX, 144, 'THANK YOU FOR YOUR PURCHASE!', $inkBlack, 2, 2);
            imageline($img, $offsetX + 44, 174, $offsetX + 556, 174, $lineGray);
            imageline($img, $offsetX + 44, 180, $offsetX + 556, 180, $lineGray);

            $fx = $offsetX + 48;
            $fw = 504;
            $fh = 294;
            $gapY = 22;
            $startY = 202;
            $pad = 14;

            for ($row = 0; $row < 4; $row++) {
                $fy = $startY + ($row * ($fh + $gapY));

                imagesetthickness($img, 2);
                imagerectangle($img, $fx, $fy, $fx + $fw, $fy + $fh, $borderGray);
                foreach ([[$fx, $fy], [$fx + $fw, $fy], [$fx, $fy + $fh], [$fx + $fw, $fy + $fh]] as [$cx, $cy]) {
                    imagefilledellipse($img, $cx, $cy, 22, 22, $paperWhite);
                    imagearc($img, $cx, $cy, 22, 22, 0, 360, $borderGray);
                }

                $sx = $fx + $pad;
                $sy = $fy + $pad;
                $sw = $fw - ($pad * 2);
                $sh = $fh - ($pad * 2);

                imagealphablending($img, false);
                imagefilledrectangle($img, $sx, $sy, $sx + $sw, $sy + $sh, $transparent);
                imagealphablending($img, true);

                $slotsData[] = ['slot_number' => $slotNum++, 'x' => $sx, 'y' => $sy, 'width' => $sw, 'height' => $sh];
            }

            // Garis putus-putus & Hati
            $dashY = 1482;
            for ($dx = $offsetX + 48; $dx <= $offsetX + 265; $dx += 18) {
                imageline($img, $dx, $dashY, $dx + 10, $dashY, $lineGray);
            }
            for ($dx = $offsetX + 325; $dx <= $offsetX + 542; $dx += 18) {
                imageline($img, $dx, $dashY, $dx + 10, $dashY, $lineGray);
            }
            imagearc($img, $centerX - 6, $dashY - 2, 14, 14, 180, 360, $inkBlack);
            imagearc($img, $centerX + 6, $dashY - 2, 14, 14, 180, 360, $inkBlack);
            imageline($img, $centerX - 13, $dashY - 1, $centerX, $dashY + 12, $inkBlack);
            imageline($img, $centerX + 13, $dashY - 1, $centerX, $dashY + 12, $inkBlack);

            // Teks tajam THANK YOU! & WE APPRECIATE YOUR SUPPORT
            $this->drawCrispText($img, $centerX, 1506, 'THANK YOU!', $inkBlack, 3, 3);
            $this->drawCrispText($img, $centerX, 1546, 'WE APPRECIATE YOUR SUPPORT', $inkBlack, 2, 2);

            // Barcode tajam
            $barX = $offsetX + 74;
            $barEnd = $offsetX + 526;
            $barTop = 1582;
            $barBot = 1656;
            $pattern = [4, 2, 6, 2, 2, 4, 8, 2, 4, 2, 6, 4, 2, 2, 6, 2, 4, 6, 2, 4, 2, 8, 2, 4, 2, 6];
            $pIdx = 0;
            $curX = $barX;
            while ($curX < $barEnd) {
                $wBar = $pattern[$pIdx % count($pattern)];
                if ($pIdx % 2 === 0 && ($curX + $wBar) <= $barEnd) {
                    imagefilledrectangle($img, $curX, $barTop, $curX + $wBar - 1, $barBot, $inkBlack);
                }
                $curX += $wBar + 2;
                $pIdx++;
            }

            // Footer SNAPBOX â€¢ HAVE A GREAT DAY! tajam
            $this->drawCrispText($img, $centerX, 1676, 'SNAPBOX  â€¢  HAVE A GREAT DAY!', $inkBlack, 2, 3);
        }

        $this->saveFrameAsset($img, 'frames/receipt-twin-strip.png', [
            'name'          => 'Snapbox Receipt Strip',
            'layout_type'   => 'Twin Strip 8',
            'slot_count'    => 8,
            'bg_color'      => '#FCFCFC',
            'text_color'    => '#18181C',
            'canvas_width'  => $width,
            'canvas_height' => $height,
        ], $slotsData);
    }

    /**
     * Vector-Block Crisp Typography Renderer (Anti-Blur 100% Tajam)
     */
    private function drawCrispText($img, int $centerX, int $y, string $text, int $color, int $px = 3, int $gap = 3): void
    {
        $glyphs = [
            'A' => ['01110','10001','10001','11111','10001','10001','10001'],
            'B' => ['11110','10001','10001','11110','10001','10001','11110'],
            'C' => ['01111','10000','10000','10000','10000','10000','01111'],
            'D' => ['11110','10001','10001','10001','10001','10001','11110'],
            'E' => ['11111','10000','10000','11110','10000','10000','11111'],
            'F' => ['11111','10000','10000','11110','10000','10000','10000'],
            'G' => ['01111','10000','10000','10111','10001','10001','01111'],
            'H' => ['10001','10001','10001','11111','10001','10001','10001'],
            'I' => ['11111','00100','00100','00100','00100','00100','11111'],
            'K' => ['10001','10010','10100','11000','10100','10010','10001'],
            'L' => ['10000','10000','10000','10000','10000','10000','11111'],
            'M' => ['10001','11011','10101','10101','10001','10001','10001'],
            'N' => ['10001','11001','10101','10011','10001','10001','10001'],
            'O' => ['01110','10001','10001','10001','10001','10001','01110'],
            'P' => ['11110','10001','10001','11110','10000','10000','10000'],
            'R' => ['11110','10001','10001','11110','10100','10010','10001'],
            'S' => ['01111','10000','10000','01110','00001','00001','11110'],
            'T' => ['11111','00100','00100','00100','00100','00100','00100'],
            'U' => ['10001','10001','10001','10001','10001','10001','01110'],
            'V' => ['10001','10001','10001','10001','10001','01010','00100'],
            'W' => ['10001','10001','10001','10101','10101','11011','10001'],
            'X' => ['10001','10001','01010','00100','01010','10001','10001'],
            'Y' => ['10001','10001','01010','00100','00100','00100','00100'],
            '0' => ['01110','10011','10101','10101','11001','10001','01110'],
            '2' => ['01110','10001','00001','00110','01000','10000','11111'],
            '6' => ['01110','10000','10000','11110','10001','10001','01110'],
            '8' => ['01110','10001','10001','01110','10001','10001','01110'],
            '!' => ['00100','00100','00100','00100','00100','00000','00100'],
            '.' => ['00000','00000','00000','00000','00000','01100','01100'],
            'â€¢' => ['00000','00000','01110','01110','01110','00000','00000'],
            ' ' => ['00000','00000','00000','00000','00000','00000','00000'],
        ];

        $text = strtoupper($text);
        $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
        $charW = 5 * $px;
        $totalW = (count($chars) * $charW) + (max(0, count($chars) - 1) * $gap);
        $curX = (int) ($centerX - ($totalW / 2));

        foreach ($chars as $ch) {
            $map = $glyphs[$ch] ?? $glyphs[' '];
            for ($r = 0; $r < 7; $r++) {
                for ($c = 0; $c < 5; $c++) {
                    if ($map[$r][$c] === '1') {
                        imagefilledrectangle(
                            $img,
                            $curX + ($c * $px),
                            $y + ($r * $px),
                            $curX + (($c + 1) * $px) - 1,
                            $y + (($r + 1) * $px) - 1,
                            $color
                        );
                    }
                }
            }
            $curX += $charW + $gap;
        }
    }

    private function drawFiveStar($img, int $cx, int $cy, int $outerR, int $color): void
    {
        $innerR = (int) ($outerR * 0.42);
        $pts = [];
        for ($i = 0; $i < 10; $i++) {
            $r = ($i % 2 === 0) ? $outerR : $innerR;
            $angle = deg2rad(-90 + ($i * 36));
            $pts[] = (int) ($cx + cos($angle) * $r);
            $pts[] = (int) ($cy + sin($angle) * $r);
        }
        imagefilledpolygon($img, $pts, 10, $color);
    }

    private function drawSparkle($img, int $cx, int $cy, int $r, int $color): void
    {
        $in = max(2, (int) ($r * 0.3));
        $pts = [$cx, $cy - $r, $cx + $in, $cy - $in, $cx + $r, $cy, $cx + $in, $cy + $in, $cx, $cy + $r, $cx - $in, $cy + $in, $cx - $r, $cy, $cx - $in, $cy - $in];
        imagefilledpolygon($img, $pts, 8, $color);
    }
}