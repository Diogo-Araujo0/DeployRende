<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingTypeTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_type_id',
        'locale',
        'name',
    ];

    public $timestamps = true;

    public function trainingType()
    {
        return $this->belongsTo(TrainingType::class);
    }
}
