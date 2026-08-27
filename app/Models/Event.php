<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'institution_id',
        'title',
        'slug',
        'description',
        'location',
        'starts_at',
        'ends_at',
        'featured_image_path',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('starts_at');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('is_published', true)
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at');
    }
}
