<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'locale',
        'description',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
