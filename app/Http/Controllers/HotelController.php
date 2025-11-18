<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class HotelController extends Controller
{
    public function index()
    {
        try {
            // Récupérer tous les hôtels
            $hotels = Hotel::all(); 
    
            // Retourner les hôtels sous forme de réponse JSON
            return response()->json([
                'success' => true,
                'hotels' => $hotels
            ]);
        } catch (\Exception $e) {
            // Gérer les erreurs si la récupération des hôtels échoue
            return response()->json([
                'success' => false,
                'message' => "Erreur lors de la récupération des hôtels: " . $e->getMessage()
            ]);
        }
    }
    

    public function store(Request $request)
    {
        try {
            // Créer un nouvel hôtel avec les données du formulaire
            $hotel = new Hotel([
                "nom" => $request->input('nom'),
                "image_hotel" => $request->input('image_hotel'),
                "ville" => $request->input('ville'),
                "description" => $request->input('description'),
                "nbre_etoiles" => $request->input('nbre_etoiles'),
                "equipements" => $request->input('equipements'), // c’est déjà un array, Laravel va le convertir en JSON
            ]);

            // Sauvegarder l'hôtel dans la base de données
            $hotel->save();

            // Retourner la réponse JSON avec l'objet hôtel créé
            return response()->json([
                'success' => true,
                'message' => 'Hôtel créé avec succès!',
                'hotel' => $hotel
            ]);
        } catch (\Exception $e) {
            return response()->json("insertion impossible {$e->getMessage()}");
        }
    }

    public function getHotelById($id)
{
    try {
        // Récupérer l'hôtel avec l'ID spécifié
        $hotel = Hotel::findOrFail($id); // Utilisation de findOrFail pour lever une exception si l'hôtel n'est pas trouvé
        
        // Retourner la réponse JSON avec les informations de l'hôtel
        return response()->json([
            'success' => true,
            'hotel' => $hotel
        ]);
    } catch (\Exception $e) {
        // En cas d'erreur, retourner une réponse d'erreur
        return response()->json([
            'success' => false,
            'message' => "Hôtel introuvable: {$e->getMessage()}"
        ]);
    }
}

public function filter(Request $request)
{
    try {
        // Démarrer la requête pour récupérer tous les hôtels
        $query = Hotel::query();
    
        // Filtrer par nom si le paramètre 'nom' est présent dans la requête
        if ($request->filled('nom')) {
            $query->where('nom', 'like', '%' . $request->nom . '%');
        }
    
        // Filtrer par ville si le paramètre 'ville' est présent dans la requête
        if ($request->filled('ville')) {
            $query->where('ville', 'like', '%' . $request->ville . '%');
        }
    
        // Filtrer par nombre d'étoiles si le paramètre 'nbre_etoiles' est présent dans la requête
        if ($request->filled('nbre_etoiles')) {
            $query->where('nbre_etoiles', $request->nbre_etoiles);
        }
    
        // Exécuter la requête et récupérer les résultats
        $hotels = $query->get();
    
        // Vérifier si aucun hôtel n'a été trouvé
        if ($hotels->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun hôtel trouvé avec ces critères.'
            ]);
        }
    
        // Retourner les résultats sous forme de réponse JSON
        return response()->json([
            'success' => true,
            'hotels' => $hotels
        ]);
    } catch (\Exception $e) {
        // Gérer l'erreur en cas de problème avec la récupération des hôtels
        return response()->json([
            'success' => false,
            'message' => "Erreur lors du filtrage: " . $e->getMessage()
        ]);
    }
}



    public function show($id)
    {
        try {
            // Récupérer l'hôtel avec ses chambres et l'offre associée
            $hotel = Hotel::with(['chambres', 'offre'])->findOrFail($id);
    
            // Appliquer la remise à chaque chambre, si une offre est présente
            $chambresAvecRemise = $hotel->chambres->map(function ($chambre) use ($hotel) {
                // Appliquer la remise uniquement si une offre existe
                $prix_avec_remise = $hotel->offre ? $chambre->prixparnuit * (1 - $hotel->offre->valeur_remise / 100) : $chambre->prixparnuit;
    
                return [
                    'id' => $chambre->id,
                    'image_chambre' => $chambre->image_chambre,
                    'type_chambre' => $chambre->type_chambre,
                    'numero' => $chambre->numero,
                    'prixparnuit' => $chambre->prixparnuit,
                    'disponibilite' => $chambre->disponibilite,
                    'hotel_id' => $chambre->hotel_id,
                    'prix_avec_remise' => $prix_avec_remise,  // Prix après remise
                ];
            });
    
            // Retourner l'hôtel avec tous ses attributs, chambres et offre
            return response()->json([
                'success' => true,
                'hotel' => [
                    'id' => $hotel->id,
                    'nom' => $hotel->nom,
                    'image_hotel' => $hotel->image_hotel,
                    'ville' => $hotel->ville,
                    'description' => $hotel->description,
                    'nbre_etoiles' => $hotel->nbre_etoiles,
                    'equipements' => $hotel->equipements,
                    'chambres' => $chambresAvecRemise,
                    'offre' => $hotel->offre ? [
                        'titre' => $hotel->offre->titre,
                        'description' => $hotel->offre->description,
                        'valeur_remise' => $hotel->offre->valeur_remise,
                        'date_fin_promo' => $hotel->offre->date_fin_promo,
                    ] : null,  // Si aucune offre n'est associée, retourner null
                ]
            ]);
    
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Problème de récupération: {$e->getMessage()}"
            ]);
        }
    }
    
    
    

    public function update(Request $request, $id)
    {
        try {
            $hotel = Hotel::findorFail($id);
            $hotel->update($request->all());
            return response()->json($hotel);
        } catch (\Exception $e) {
            return response()->json("probleme de modification {$e->getMessage()}");
        }
    }

    public function destroy($id)
    {
        $hotel = Hotel::find($id);
        if (!$hotel) {
            return response()->json(['message' => 'Hotel not found'], 404);
        }

        $hotel->delete();
        return response()->json(['message' => 'Hotel deleted successfully'], 200);
    }

  

    public function getChambresByHotelId($id)
{
    try {
        // Récupérer l'hôtel avec ses chambres et offre
        $hotel = Hotel::with(['chambres', 'offre'])->findOrFail($id);

        // Appliquer la remise (si offre existe) sur chaque chambre
        $chambresAvecRemise = $hotel->chambres->map(function ($chambre) use ($hotel) {
            $prix_avec_remise = $hotel->offre
                ? $chambre->prixparnuit * (1 - $hotel->offre->valeur_remise / 100)
                : $chambre->prixparnuit;

            return [
                'id' => $chambre->id,
                'image_chambre' => $chambre->image_chambre,
                'type_chambre' => $chambre->type_chambre,
                'numero' => $chambre->numero,
                'prixparnuit' => $chambre->prixparnuit,
                'disponibilite' => $chambre->disponibilite,
                'hotel_id' => $chambre->hotel_id,
                'prix_avec_remise' => $prix_avec_remise,
            ];
        });

        return response()->json([
            'success' => true,
            'chambres' => $chambresAvecRemise
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => "Erreur lors de la récupération des chambres: {$e->getMessage()}"
        ]);
    }
}



    
}