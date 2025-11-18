<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commentaire extends Model
{
    protected $fillable = ['client_id', 'hotel_id', 'note', 'message', 'statut'];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function ajouterCommentaireOuEvaluer()
    {
        // Logique d'ajout ou d'évaluation (peut être implémentée dans le contrôleur)
    }
}