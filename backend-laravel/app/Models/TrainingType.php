<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasTranslations;

class TrainingType extends Model
{
    use HasFactory, HasTranslations;

    public $timestamps = false;

    protected $fillable = [
        'profession_id',
        'type',
        'enabled',
        'icon',
    ];

    protected array $translatable = ['name'];

    public function translations()
    {
        return $this->hasMany(TrainingTypeTranslation::class);
    }

    public function profession()
    {
        return $this->belongsTo(Profession::class);
    }

    public function caseTypes()
    {
        return $this->hasMany(CaseType::class);
    }

    public function cases()
    {
        return $this->hasMany(CaseModel::class, 'training_type_id');
    }
}
