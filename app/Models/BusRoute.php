<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusRoute extends Model
{
    protected $guarded = [];
    protected $casts = ['stops_json' => 'array'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function students() { return $this->hasMany(Student::class); }
    public function logs() { return $this->hasMany(BusLog::class); }
}
