<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseEvaluationCriteria extends Model
{
    use HasFactory;

    protected $table = 'case_evaluation_criteria';

    protected $fillable = [
        'case_id',
        'evaluation_criteria_id',
        'weight',
    ];

    public function case()
    {
        return $this->belongsTo(CaseModel::class, 'case_id');
    }

    public function evaluationCriterion()
    {
        return $this->belongsTo(EvaluationCriterion::class, 'evaluation_criteria_id');
    }

    public function guidedQuestions()
    {
        return $this->hasMany(CaseCriteriaGuidedQuestion::class, 'case_evaluation_criteria_id');
    }
}