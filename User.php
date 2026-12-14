<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    protected $fillable = ['name', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function isAdmin(): bool { return $this->role === 'admin' && $this->status === 'active'; }
    public function isTeacher(): bool { return $this->role === 'teacher' && $this->status === 'active'; }
    public function isStudent(): bool { return $this->role === 'student' && $this->status === 'active'; }

    public function enrollments(): HasMany { return $this->hasMany(Enrollment::class); }
    public function taughtCourses(): HasMany { return $this->hasMany(Course::class, 'teacher_id'); }
}
