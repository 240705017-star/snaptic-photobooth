<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('photostrips', function (Blueprint $table) {
            if (!Schema::hasColumn('photostrips', 'image_data')) {
                $table->longText('image_data')->nullable()->after('image_path');
            }
            if (!Schema::hasColumn('photostrips', 'raw_photos_data')) {
                $table->longText('raw_photos_data')->nullable()->after('image_data');
            }
        });
    }

    public function down(): void
    {
        Schema::table('photostrips', function (Blueprint $table) {
            $table->dropColumn(['image_data', 'raw_photos_data']);
        });
    }
};