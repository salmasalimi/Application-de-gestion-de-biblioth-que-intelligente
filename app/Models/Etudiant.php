<?php



namespace App\Models;

class Etudiant extends User
{
    protected static function booted()
    {
        static::addGlobalScope('type', function ($query) {
            $query->where('type', 'etudiant');
        });
    }
}
