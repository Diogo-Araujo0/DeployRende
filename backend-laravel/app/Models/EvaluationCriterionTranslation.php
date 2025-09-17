<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationCriterionTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'evaluation_criterion_id',
        'locale',
        'name',
        'description',
    ];

    public function evaluationCriterion()
    {
        return $this->belongsTo(EvaluationCriterion::class);
    }
}
