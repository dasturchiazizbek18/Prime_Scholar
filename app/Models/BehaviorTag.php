<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BehaviorTag extends Model
{
    protected $guarded = [];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
}
