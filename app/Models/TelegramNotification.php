<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelegramNotification extends Model
{
    protected $guarded = [];
    protected $casts = ['action_links_json' => 'array', 'sent_at' => 'datetime'];
    public function branch() { return $this->belongsTo(Branch::class); }
    public function student() { return $this->belongsTo(Student::class); }
}
