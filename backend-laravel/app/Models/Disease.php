<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasTranslations;

class Disease extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'enabled',
        'heart_auscultation',
        'lung_auscultation',
        'eye_exam',
        'specialty_id',
    ];

    protected array $translatable = ['name', 'description'];

    public function translations()
    {
        return $this->hasMany(DiseaseTranslation::class);
    }

    protected $casts = [
        'enabled' => 'boolean',
        'heart_auscultation' => 'array',
        'lung_auscultation' => 'array',
        'eye_exam' => 'array',
    ];

    /**
     * Get cases that use this disease
     */
    public function cases()
    {
        return $this->hasMany(CaseModel::class, 'disease_id');
    }

    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }

    /**
     * Scope to get only enabled diseases
     */
    public function scopeEnabled($query)
    {
        return $query->where('enabled', true);
    }
}
