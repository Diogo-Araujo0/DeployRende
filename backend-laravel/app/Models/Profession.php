<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasTranslations;

class Profession extends Model
{
    use HasFactory, HasTranslations;

    public $timestamps = false;

    protected $fillable = [
        'enabled',
        'icon',
    ];

    protected array $translatable = ['name'];

    /**
     * Translations relation
     */
    public function translations()
    {
        return $this->hasMany(ProfessionTranslation::class);
    }

    public function trainingTypes()
    {
        return $this->hasMany(TrainingType::class);
    }

    public function examSets()
    {
        return $this->hasMany(ExamSet::class);
    }

    public function cases()
    {
        return $this->hasMany(CaseModel::class, 'profession_id');
    }
}
