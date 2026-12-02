<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $guarded = [];
    protected $casts = ['rubric_json' => 'array', 'graded_at' => 'datetime', 'score_numeric' => 'float'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
}
