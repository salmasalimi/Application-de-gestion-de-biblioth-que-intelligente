<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Livre extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'auteur',
        'photo',
        'quantite',
        'description',
        'disponible'
    ];

    protected $appends = ['photo_url'];

    public function getPhotoUrlAttribute()
    {
        // Si pas de photo, retourner une image par défaut
        if (empty($this->photo)) {
            return asset('images/default-book.jpg');
        }

        // Vérifier d'abord dans le storage public
        if (Storage::disk('public')->exists($this->photo)) {
            return Storage::disk('public')->url($this->photo);
        }

        // Vérifier si c'est un chemin direct
        if (file_exists(public_path($this->photo))) {
            return asset($this->photo);
        }

        return asset('images/default-book.jpg');
    }

    public function emprunts()
    {
        return $this->hasMany(Emprunt::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'emprunts')
                   ->withPivot('date_emprunt', 'date_retour_prevue', 'date_retour_effective', 'penalite')
                   ->withTimestamps();
    }

    public function avis()
    {
        return $this->hasMany(Avis::class);
    }
}