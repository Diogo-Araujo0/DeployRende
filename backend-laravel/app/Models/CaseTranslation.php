<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_id',
        'locale',
        'title_practice',
        'title_exam',
        'description',
        'patient_prompt',
        'condition_name',
    ];

    public function case()
    {
        return $this->belongsTo(CaseModel::class, 'case_id');
    }
}
