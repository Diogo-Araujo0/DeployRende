<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamSetTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_set_id',
        'locale',
        'name',
    ];

    public function examSet()
    {
        return $this->belongsTo(ExamSet::class);
    }
}
