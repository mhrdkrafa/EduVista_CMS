<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Institution extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'code',
        'type',
        'short_description',
        'description',
        'logo_path',
        'cover_path',
        'address',
        'phone',
        'email',
        'website_url',
        'principal_name',
        'student_count',
        'teacher_count',
        'staff_count',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'student_count' => 'integer',
            'teacher_count' => 'integer',
            'staff_count' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(InstitutionSocialLink::class)->orderBy('sort_order');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function galleryAlbums(): HasMany
    {
        return $this->hasMany(GalleryAlbum::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function academicCalendars(): HasMany
    {
        return $this->hasMany(AcademicCalendar::class);
    }

    public function admissionPrograms(): BelongsToMany
    {
        return $this->belongsToMany(AdmissionProgram::class, 'admission_institution');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
