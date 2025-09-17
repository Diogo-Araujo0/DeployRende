<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialtyTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'specialty_id',
        'locale',
        'name',
    ];

    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }
}
