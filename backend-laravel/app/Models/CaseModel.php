<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; 
use App\Models\Traits\HasTranslations;


class CaseModel extends Model
{
    use HasFactory, HasTranslations;

    protected $table = 'cases';

    public $timestamps = false;

    protected $casts = [
        'settings' => 'array',
    ];

    protected $fillable = [
        'profession_id',
        'training_type_id',
        'case_type_id',
        'specialty_id',
        'disease_id',
        'duration_minutes',
        'preparation_minutes',
        'supports_guided',
        'enabled',
        'icon',
        // Campos de CaseDetail
        'patient_avatar_id',
        'clinical_scene_id',
        'outfit',
        'settings',
        'content_weight',
        'communication_weight',
    ];

    protected array $translatable = [
        'title_practice',
        'title_exam',
        'description',
        'patient_prompt',
    ];

    public function translations()
    {
        return $this->hasMany(CaseTranslation::class, 'case_id');
    }

    public function disease()
    {
        return $this->belongsTo(Disease::class);
    }

    public function profession()
    {
        return $this->belongsTo(Profession::class);
    }

    public function trainingType()
    {
        return $this->belongsTo(TrainingType::class);
    }

    public function caseType()
    {
        return $this->belongsTo(CaseType::class);
    }

    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }

    public function evaluationCriteria(): BelongsToMany
    {
        return $this->belongsToMany(EvaluationCriterion::class, 'case_evaluation_criteria', 'case_id', 'evaluation_criterion_id')
                    ->withPivot('weight');
    }

    /**
     * Generate automatic title_exam (OSCE + number)
     */
    public static function generateTitleExam()
    {
        // Generate based on next case id (avoids reliance on base title columns)
        $nextId = (int) (self::max('id') ?? 0) + 1;
        $nextNumber = $nextId;
        return "OSCE " . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Set settings attribute and extract individual fields
     */
    public function setSettingsAttribute($value)
    {
        $this->attributes['settings'] = json_encode($value);
        
        // Extract values to individual fields
        if (is_array($value)) {
            if (isset($value['durationMinutes'])) {
                $this->attributes['duration_minutes'] = (int) $value['durationMinutes'];
            }
            if (isset($value['preparationMinutes'])) {
                $this->attributes['preparation_minutes'] = (int) $value['preparationMinutes'];
            }
        }
    }



    /**
     * Boot method to set default values
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($case) {
            if (!isset($case->supports_guided)) {
                $case->supports_guided = true;
            }
        });

        static::saving(function ($case) {
            // Extract values from settings JSON to individual fields
            if ($case->settings) {
                if (isset($case->settings['durationMinutes'])) {
                    $case->duration_minutes = (int) $case->settings['durationMinutes'];
                }
                if (isset($case->settings['preparationMinutes'])) {
                    $case->preparation_minutes = (int) $case->settings['preparationMinutes'];
                }
            }

            // Validate settings if they exist
            if ($case->settings && isset($case->settings['durationMinutes']) && isset($case->settings['warningMinutes'])) {
                $duration = (int) $case->settings['durationMinutes'];
                $warning = (int) $case->settings['warningMinutes'];
                
                if ($warning >= $duration) {
                    throw ValidationException::withMessages([
                        'settings.warningMinutes' => '⚠️ Warning time must be less than duration time. Please enter a value smaller than ' . $duration . ' minutes.'
                    ]);
                }
            }
        });
    }
}
