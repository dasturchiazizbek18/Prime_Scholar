<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountGrant extends Model
{
    protected $table = 'discounts_grants';
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean'];
    public function branch() { return $this->belongsTo(Branch::class); }
}
