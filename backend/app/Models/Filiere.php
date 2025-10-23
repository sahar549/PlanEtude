<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne; // ✅ bon import


class Filiere extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'nom', 'niveau', 'created_by'];

    public function chef()
    {
        return $this->belongsTo(User::class, 'chef_departement_id');
    }

    public function createur()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

     public function planEtude(): HasOne
    {
        return $this->hasOne(PlanEtude::class);
    }
}
