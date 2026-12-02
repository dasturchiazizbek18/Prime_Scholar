<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $guarded = [];
    protected $casts = ['is_available' => 'boolean'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function scheduleSlots() { return $this->hasMany(ScheduleSlot::class); }
}
