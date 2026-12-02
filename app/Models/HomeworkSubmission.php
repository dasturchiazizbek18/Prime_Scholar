<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeworkSubmission extends Model
{
    protected $guarded = [];
    protected $casts = ['submitted_at' => 'datetime', 'is_late' => 'boolean'];
    public function homework() { return $this->belongsTo(Homework::class); }
    public function student() { return $this->belongsTo(Student::class); }
}
