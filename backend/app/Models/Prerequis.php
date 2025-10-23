<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prerequis extends Model
{
                use HasFactory;

    protected $fillable = ['ecue_id', 'contenu'];


    public function ecue()
    {
        return $this->belongsTo(Ecue::class, 'ecue_id');
    }
}
