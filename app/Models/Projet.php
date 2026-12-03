<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Projet extends Model
{
    protected $fillable = [
        "user_id",
        "nom",
        "description",
        "statut",
        "date_debut",
        "date_fin"
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function taches(): HasMany
    {
        return $this->hasMany(Tache::class);
    }
}
