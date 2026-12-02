<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $guarded = [];

    public function branch() { return $this->belongsTo(Branch::class); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function homeroomTeacher() { return $this->belongsTo(User::class, 'homeroom_teacher_id'); }
    public function room() { return $this->belongsTo(Room::class); }
    public function students() { return $this->hasMany(Student::class); }
    public function scheduleSlots() { return $this->hasMany(ScheduleSlot::class); }
    public function homeworks() { return $this->hasMany(Homework::class); }
}
