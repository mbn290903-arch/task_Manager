<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tache extends Model
{
    protected $fillable = [
        "projet_id",
        "titre",
        "description",
        "statut",
        "priorite",
        "date_echeance"
    ];

    public function projet(){
        return $this->belongsTo(Projet::class);
    }
}
