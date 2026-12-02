<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $guarded = [];
    protected $casts = ['issued_at' => 'datetime'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function requestedBy() { return $this->belongsTo(User::class, 'requested_by_id'); }
}
