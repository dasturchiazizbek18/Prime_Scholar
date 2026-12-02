<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HrCheckin extends Model
{
    protected $guarded = [];
    protected $casts = ['date' => 'date', 'check_in_at' => 'datetime', 'check_out_at' => 'datetime'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function user() { return $this->belongsTo(User::class); }
}
