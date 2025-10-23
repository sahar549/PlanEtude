<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Commentaire extends Model
{
    use HasFactory;

    protected $fillable = ['ecue_id', 'user_id', 'contenu'];

    public function ecue()
    {
        return $this->belongsTo(Ecue::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}


