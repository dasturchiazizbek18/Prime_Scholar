<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    protected $guarded = [];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function students() { return $this->belongsToMany(Student::class, 'club_enrollments')->withPivot('enrolled_at'); }
}
