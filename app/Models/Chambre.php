<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chambre extends Model
{
    protected $fillable = ['image_chambre','type_chambre', 'numero', 'prixparnuit', 'disponibilite', 'hotel_id'];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class,'hotel_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function reserverChambre()
    {
        $this->disponibilite = 'reserve';
        $this->save();
    }

    public function prixAvecRemise()
    {
        // Récupérer l'offre de l'hôtel
        $offre = $this->hotel->offre;

        if ($offre && $offre->valeur_remise) {
            // Calculer le prix après remise
            $remise = $offre->valeur_remise; // Pourcentage de remise
            $prixInitial = $this->prixparnuit;

            // Calcul du prix après remise
            $prixFinal = $prixInitial - ($prixInitial * $remise / 100);

            return $prixFinal;
        }

        // Si aucune remise n'est appliquée, retourner le prix initial
        return $this->prixparnuit;
    }
}