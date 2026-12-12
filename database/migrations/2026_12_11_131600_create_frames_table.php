<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('frames', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('layout_type');
            $table->integer('slot_count');
            $table->string('bg_color')->default('#111827');
            $table->string('text_color')->default('#D9F99D');
            $table->string('overlay_image')->nullable();
            $table->integer('canvas_width')->default(640);
            $table->integer('canvas_height')->default(1500);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('frames');
    }
};