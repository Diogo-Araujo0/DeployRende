<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasTranslations;

class ClinicalScene extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'scene_id',
        'enabled',
    ];

    // Mark translated attributes for HasTranslations trait
    protected array $translatable = ['name', 'description'];

    protected $casts = [
        'enabled' => 'boolean',
    ];

    public function cases()
    {
        return $this->hasMany(CaseModel::class, 'clinical_scene_id', 'scene_id');
    }

    /**
     * Translations relation
     */
    public function translations()
    {
        return $this->hasMany(ClinicalSceneTranslation::class);
    }
}