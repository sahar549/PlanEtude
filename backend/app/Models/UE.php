<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ue extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'type',
        'plan_etude_id',
        'semestre_id'
    ];

    // Relations
    public function planEtude()
    {
        return $this->belongsTo(PlanEtude::class);
    }

    public function semestre()
    {
        return $this->belongsTo(Semestre::class);
    }

    public function ecues()
    {
        return $this->hasMany(Ecue::class, 'ue_id'); // Note: correction du nom de colonne
    }
}
