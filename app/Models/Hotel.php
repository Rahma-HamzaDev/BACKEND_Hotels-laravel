<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = ['nom', 'image_hotel','ville', 'description', 'nbre_etoiles','equipements'];
    protected $casts = [
        'equipements' => 'array', // Important pour que Laravel le traite comme un tableau
    ];

    public function user()
    {
    return $this->belongsTo(User::class,"admin_id");
    }



    public function chambres()
    {
        return $this->hasMany(Chambre::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }

    public function offre()
    {
        return $this->hasOne(Offre::class);
    }

    public function rechercherHotel()
    {
        // Logique de recherche (peut être implémentée dans le contrôleur)
    }
}