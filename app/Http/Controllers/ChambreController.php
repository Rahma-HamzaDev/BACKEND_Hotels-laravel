<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ChambreController extends Controller
{
    public function index()
    {
        try {
            $chambres=Chambre::with('hotel')->get(); // Inclut la catégorie liée;
            return response()->json($chambres,200);
            } catch (\Exception $e) {
            return response()->json("Sélection impossible {$e->getMessage()}");
            }
    }

    public function store(Request $request)
    {
        try {
            $chambres = new Chambre([
                "image_chambre" => $request->input('image_chambre'),
                "type_chambre" => $request->input("type_chambre"),
                "numero" => $request->input("numero"),
                "prixparnuit" => $request->input("prixparnuit"),
                'disponibilite' => 'disponible', // Valeur par défaut
                "hotel_id" => $request->input("hotel_id")
            ]);
            $chambres->save();
            return response()->json($chambres);
        } catch (\Exception $e) {
            return response()->json("insertion impossible {$e->getMessage()}");
        }
    }

    public function show($id)
    {
        try {
            $chambres = Chambre::with('hotel')->findOrFail($id);
            return response()->json($chambres);
        } catch (\Exception $e) {
            return response()->json("Sélection impossible {$e->getMessage()}");
        }
    }

    public function update(Request $request, $id)
    {
        try {
            // On récupère la chambre existante
            $chambre = Chambre::findOrFail($id);
    
            // Mise à jour des attributs
            $chambre->image_chambre = $request->input("image_chambre");
            $chambre->type_chambre = $request->input("type_chambre");
            $chambre->numero = $request->input("numero");
            $chambre->prixparnuit = $request->input("prixparnuit");
            $chambre->disponibilite = $request->input("disponibilite");
            $chambre->hotel_id = $request->input("hotel_id");
    
            // Sauvegarde en base de données
            $chambre->save();
    
            // Réponse JSON avec la chambre mise à jour
            return response()->json($chambre, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Mise à jour impossible',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function destroy($id)
    {
        try {
            $category=Chambre::findOrFail($id);
            $category->delete();
            return response()->json("Chambre supprimée avec succes");
            } catch (\Exception $e) {
            return response()->json("Suppression impossible {$e->getMessage()}");
            }
    }

    public function filter(Request $request)
    {
        try {
            // Créer la requête de base
            $query = Chambre::with('hotel');
    
            // Filtrer par type_chambre si présent
            if ($request->filled('type_chambre')) {
                $query->where('type_chambre', 'like', '%' . $request->type_chambre . '%');
            }
    
            // Filtrer par disponibilite si présent
            if ($request->filled('disponibilite')) {
                $query->where('disponibilite', $request->disponibilite);
            }
    
            // Trier par prixparnuit si un ordre est fourni (asc ou desc)
            if ($request->filled('order_by_prix')) {
                $order = strtolower($request->order_by_prix) === 'desc' ? 'desc' : 'asc';
                $query->orderBy('prixparnuit', $order);
            }
    
            // Exécuter la requête
            $chambres = $query->get();
    
            if ($chambres->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune chambre ne correspond aux critères de recherche.'
                ]);
            }
    
            return response()->json([
                'success' => true,
                'chambres' => $chambres
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du filtrage: ' . $e->getMessage()
            ]);
        }
    }
    
}