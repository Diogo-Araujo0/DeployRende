<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasTranslations;

class CaseType extends Model
{
    use HasFactory, HasTranslations;

    public $timestamps = false;

    protected $fillable = [
        'training_type_id',
        'supports_guided',
        'enabled',
        'icon',
    ];

    protected array $translatable = ['name'];

    public function translations()
    {
        return $this->hasMany(CaseTypeTranslation::class);
    }

    public function trainingType()
    {
        return $this->belongsTo(TrainingType::class);
    }

    public function specialties()
    {
        return $this->hasMany(Specialty::class);
    }

    public function cases()
    {
        return $this->hasMany(CaseModel::class, 'case_type_id');
    }
}
