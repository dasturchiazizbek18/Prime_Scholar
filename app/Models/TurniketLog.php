<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TurniketLog extends Model
{
    protected $guarded = [];
    protected $casts = ['logged_at' => 'datetime'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function student() { return $this->belongsTo(Student::class); }
}
