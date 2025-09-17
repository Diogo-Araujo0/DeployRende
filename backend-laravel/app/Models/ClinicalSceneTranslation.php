<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClinicalSceneTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'clinical_scene_id',
        'locale',
        'name',
        'description',
    ];


    public function clinicalScene()
    {
        return $this->belongsTo(ClinicalScene::class);
    }
}
