<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasTranslations;

class Patient extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'name',
        'avatar_id',
        'gender',
        'age',
        'enabled',
    ];

    protected array $translatable = ['description'];

    protected $casts = [
        'enabled' => 'boolean',
    ];

    public function translations()
    {
        return $this->hasMany(PatientTranslation::class);
    }

    public function cases()
    {
        return $this->hasMany(CaseModel::class, 'patient_avatar_id', 'avatar_id');
    }
} 