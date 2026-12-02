<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    protected $guarded = [];
    public function students() { return $this->belongsToMany(Student::class, 'student_badges')->withPivot('awarded_at'); }
}
