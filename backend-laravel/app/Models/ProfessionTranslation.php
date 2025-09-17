<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfessionTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'profession_id',
        'locale',
        'name',
    ];

    public $timestamps = true;

    public function profession()
    {
        return $this->belongsTo(Profession::class);
    }
}
