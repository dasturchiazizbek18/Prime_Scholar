<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Homework extends Model
{
    protected $table = 'homeworks';
    protected $guarded = [];
    protected $casts = ['deadline' => 'datetime'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function submissions() { return $this->hasMany(HomeworkSubmission::class); }
}
