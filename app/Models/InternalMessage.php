<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternalMessage extends Model
{
    protected $guarded = [];
    protected $casts = ['is_urgent' => 'boolean'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function sender() { return $this->belongsTo(User::class, 'sender_id'); }
}
