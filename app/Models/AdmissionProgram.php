<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdmissionProgram extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'academic_year',
        'description',
        'hero_image_path',
        'status',
        'opens_at',
        'closes_at',
        'registration_url',
        'brochure_document_id',
        'contact_name',
        'contact_phone',
        'contact_email',
    ];

    protected function casts(): array
    {
        return [
            'opens_at' => 'datetime',
            'closes_at' => 'datetime',
        ];
    }

    public function institutions(): BelongsToMany
    {
        return $this->belongsToMany(Institution::class, 'admission_institution');
    }

    public function brochureDocument(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'brochure_document_id');
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(AdmissionRequirement::class)->orderBy('sort_order');
    }

    public function steps(): HasMany
    {
        return $this->hasMany(AdmissionStep::class)->orderBy('sort_order');
    }

    public function fees(): HasMany
    {
        return $this->hasMany(AdmissionFee::class)->orderBy('sort_order');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(AdmissionFaq::class)->orderBy('sort_order');
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open')
            ->where(function ($q) {
                $q->whereNull('opens_at')->orWhere('opens_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('closes_at')->orWhere('closes_at', '>=', now());
            });
    }

    public function isOpen(): bool
    {
        if ($this->status !== 'open') {
            return false;
        }

        if ($this->opens_at && $this->opens_at->isFuture()) {
            return false;
        }

        if ($this->closes_at && $this->closes_at->isPast()) {
            return false;
        }

        return true;
    }
}
