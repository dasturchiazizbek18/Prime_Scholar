<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $guarded = [];
    protected $casts = ['date' => 'date', 'synced_from_offline' => 'boolean'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
}
