<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BhajanSong extends Model
{
    protected $table = 'bhajan_songs';

    protected $fillable = ['song_title', 'evening_on', 'raga_name', 'leader_name', 'order_no', 'rehearsed', 'note'];

    protected $casts = ['evening_on' => 'date', 'rehearsed' => 'boolean'];
}
