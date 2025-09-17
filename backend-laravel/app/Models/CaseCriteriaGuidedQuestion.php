<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseCriteriaGuidedQuestion extends Model
{
    use HasFactory;

    protected $table = 'case_criteria_guided_questions';

    protected $fillable = [
        'case_evaluation_criteria_id',
        'question_text',
        'display_order',
    ];

    public function caseEvaluationCriteria()
    {
        return $this->belongsTo(CaseEvaluationCriteria::class, 'case_evaluation_criteria_id');
    }
}