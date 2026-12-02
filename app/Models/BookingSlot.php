<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingSlot extends Model
{
    protected $guarded = [];
    protected $casts = ['date' => 'date'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function parent() { return $this->belongsTo(User::class, 'parent_id'); }
    public function student() { return $this->belongsTo(Student::class); }
}
