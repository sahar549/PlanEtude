<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlanEtude extends Model
{
    use HasFactory;

    protected $table = 'plans_etude';

    protected $fillable = [
        'filiere_id', 
    ];

     public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }
     public function ues()
    {
        return $this->hasMany(Ue::class);
    }

}
