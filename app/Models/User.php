<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'branch_id',
        'phone',
        'telegram_chat_id',
        'subject_specialty',
        'base_salary',
        'kpi_score',
        'bonus_amount',
        'qr_token',
        'avatar_color',
        'locale',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'kpi_score' => 'float',
        ];
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function children()
    {
        return $this->hasMany(Student::class, 'parent_id');
    }

    public function studentProfile()
    {
        return $this->hasOne(Student::class, 'user_id');
    }

    public function checkins()
    {
        return $this->hasMany(HrCheckin::class);
    }

    public function scheduleSlots()
    {
        return $this->hasMany(ScheduleSlot::class, 'teacher_id');
    }

    public function isDirectorOrAdmin(): bool
    {
        return in_array($this->role, ['director', 'admin'], true);
    }

    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    public function isParentOrStudent(): bool
    {
        return in_array($this->role, ['parent', 'student'], true);
    }
}
