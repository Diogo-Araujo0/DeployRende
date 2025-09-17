<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseTypeTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_type_id',
        'locale',
        'name',
    ];

    public function caseType()
    {
        return $this->belongsTo(CaseType::class);
    }
}
