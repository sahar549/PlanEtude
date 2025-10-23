<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Semestre extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom'
    ];

    // Relations
    public function ues()
    {
        return $this->hasMany(Ue::class);
    }

    public function ecues()
    {
        return $this->hasMany(Ecue::class);
    }
}