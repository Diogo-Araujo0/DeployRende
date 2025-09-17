<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuidedQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_text',
        'hint_text',
        'example_questions',
    ];

    public function caseCriteriaGuidedQuestions()
    {
        return $this->hasMany(CaseCriteriaGuidedQuestion::class, 'guided_question_id');
    }
}
