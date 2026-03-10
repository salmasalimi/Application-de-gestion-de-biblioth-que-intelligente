<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprunt extends Model
{
    protected $fillable = [
        'user_id',
        'livre_id',
        'date_emprunt',
        'date_retour_prevue',
        'date_retour_effective',
        'penalite',
    ];

 
public function user()
{
    return $this->belongsTo(User::class);
}

// App\Models\Emprunt.php
public function livre()
{
     return $this->belongsTo(Livre::class, 'livre_id');

}

}

