<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lesson extends Model
{
    protected $fillable = ['module_id', 'title', 'slug', 'content', 'video_provider', 'video_url', 'duration_minutes', 'position', 'is_preview', 'is_published'];
    protected function casts(): array { return ['is_preview' => 'boolean', 'is_published' => 'boolean']; }
    public function module(): BelongsTo { return $this->belongsTo(CourseModule::class, 'module_id'); }
}
