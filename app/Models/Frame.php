<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Frame extends Model
{
    protected $fillable = [
        'name', 'layout_type', 'slot_count', 'bg_color',
        'text_color', 'overlay_image', 'canvas_width', 'canvas_height', 'is_active'
    ];

    public function slots()
    {
        return $this->hasMany(FrameSlot::class)->orderBy('slot_number');
    }

    public function photostrips()
    {
        return $this->hasMany(Photostrip::class);
    }
}