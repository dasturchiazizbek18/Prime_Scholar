<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $guarded = [];

    protected $casts = [
        'birth_date' => 'date',
        'last_turniket_at' => 'datetime',
    ];

    public function branch() { return $this->belongsTo(Branch::class); }
    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function parent() { return $this->belongsTo(User::class, 'parent_id'); }
    public function busRoute() { return $this->belongsTo(BusRoute::class); }
    public function invoices() { return $this->hasMany(Invoice::class); }
    public function attendances() { return $this->hasMany(Attendance::class); }
    public function grades() { return $this->hasMany(Grade::class); }
    public function behaviorTags() { return $this->hasMany(BehaviorTag::class); }
    public function turniketLogs() { return $this->hasMany(TurniketLog::class); }
    public function coinTransactions() { return $this->hasMany(CoinTransaction::class); }
    public function redemptions() { return $this->hasMany(RewardRedemption::class); }
    public function certificates() { return $this->hasMany(Certificate::class); }
    public function clubs() { return $this->belongsToMany(Club::class, 'club_enrollments')->withPivot('enrolled_at'); }
    public function badges() { return $this->belongsToMany(Badge::class, 'student_badges')->withPivot('awarded_at'); }
}
