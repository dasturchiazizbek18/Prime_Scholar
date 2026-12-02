<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParentSurvey extends Model
{
    protected $guarded = [];
    protected $casts = ['is_anonymous' => 'boolean'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
}
