<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{
    use HasFactory;
     protected $fillable = [
        'user_id',
        'livre_id',
        'commentaire',
        'note',
        // ajoute ici toutes les colonnes que tu veux remplir automatiquement
    ];


   public function livre()
{
    return $this->belongsTo(Livre::class);
}


public function etudiant()
{
    return $this->belongsTo(User::class, 'user_id')
        ->where('type', 'etudiant');
}

}