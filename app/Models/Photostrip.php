<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photostrip extends Model
{
    protected $fillable = ['user_id', 'frame_id', 'image_path'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function frame()
    {
        return $this->belongsTo(Frame::class);
    }
}