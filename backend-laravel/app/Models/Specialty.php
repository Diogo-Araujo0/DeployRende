<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasTranslations;

class Specialty extends Model
{
    use HasFactory, HasTranslations;

    public $timestamps = false;

    protected $fillable = [
        'case_type_id',
        'enabled',
        'icon',
    ];

    protected array $translatable = ['name'];

    public function translations()
    {
        return $this->hasMany(SpecialtyTranslation::class);
    }

    public function caseType()
    {
        return $this->belongsTo(CaseType::class);
    }

    public function cases()
    {
        return $this->hasMany(CaseModel::class, 'specialty_id');
    }
}
