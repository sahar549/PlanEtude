<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ecue extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'titre','ue_id', 'semestre_id', 'user_id', 'hc', 'htd', 'htp',
        'credit_ecu', 'coef_ecu', 'credit_ue', 'coef_ue',
        'regime', 'moyenne_formula', 'methode_eval',
    ];
     public function ue()
    {
        return $this->belongsTo(Ue::class);
    }
        public function validateur()
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

        public function gestionnaire()
    {
        return $this->belongsTo(User::class, 'gere_par');
    }



    public function semestre()
    {
        return $this->belongsTo(Semestre::class);
    }

    public function descriptifs()
    {
        return $this->hasMany(Descriptif::class);
    }

        public function objectifs()
    {
        return $this->hasMany(Objectif::class);
    }

        public function prerequis()
    {
        return $this->hasMany(Prerequis::class);
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }
    public function getStatut(): string
{
    if ($this->valide_par) {
        return 'validé';
    }
    if ($this->gere_par) {
        return 'en_cours';
    }
    return 'brouillon';
}


}
