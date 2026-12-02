<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Substitution extends Model
{
    protected $guarded = [];
    protected $casts = ['date' => 'date'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function scheduleSlot() { return $this->belongsTo(ScheduleSlot::class); }
    public function absentTeacher() { return $this->belongsTo(User::class, 'absent_teacher_id'); }
    public function substituteTeacher() { return $this->belongsTo(User::class, 'substitute_teacher_id'); }
}
