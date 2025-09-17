<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasTranslations;

class EvaluationCriterion extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'type',
    ];

    protected array $translatable = ['name', 'description'];

    public function translations()
    {
        return $this->hasMany(EvaluationCriterionTranslation::class);
    }

    public function caseCriteria()
    {
        return $this->hasMany(CaseEvaluationCriteria::class, 'evaluation_criteria_id');
    }
}
