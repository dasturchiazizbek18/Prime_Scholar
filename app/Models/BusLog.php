<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusLog extends Model
{
    protected $guarded = [];
    protected $casts = ['logged_at' => 'datetime'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function busRoute() { return $this->belongsTo(BusRoute::class); }
    public function student() { return $this->belongsTo(Student::class); }
}
