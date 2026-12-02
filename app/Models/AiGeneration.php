<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiGeneration extends Model
{
    protected $guarded = [];
    protected $casts = ['input_json' => 'array', 'output_json' => 'array'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function targetClass() { return $this->belongsTo(SchoolClass::class, 'target_class_id'); }
    public function targetStudent() { return $this->belongsTo(Student::class, 'target_student_id'); }
}
