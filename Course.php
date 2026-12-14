<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = ['title', 'slug', 'summary', 'description', 'cover_image', 'workload_hours', 'price_cents', 'is_free', 'status', 'teacher_id', 'published_at'];
    protected function casts(): array { return ['is_free' => 'boolean', 'published_at' => 'datetime']; }
    public function teacher(): BelongsTo { return $this->belongsTo(User::class, 'teacher_id'); }
    public function modules(): HasMany { return $this->hasMany(CourseModule::class)->orderBy('position'); }
    public function enrollments(): HasMany { return $this->hasMany(Enrollment::class); }
}
