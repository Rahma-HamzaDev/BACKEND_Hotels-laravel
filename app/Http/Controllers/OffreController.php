<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OffreController extends Controller
{
    public function index()
    {
        $offres = Offre::with('hotel')->get();
        return response()->json(['offres' => $offres], 200);
    }
    public function store(Request $request)
    {
        // Validation des données de l'offre
        $validatedData = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'valeur_remise' => 'required|numeric|min:0|max:100', // Remise entre 0 et 100%
            'date_fin_promo' => 'required|date|after:today',
            'hotel_id' => 'required|exists:hotels,id',
        ]);
    
        // Vérifier si l'hôtel a déjà une offre active
        $existingOffre = Offre::where('hotel_id', $validatedData['hotel_id'])->first();
        if ($existingOffre) {
            return response()->json(['message' => 'Cet hôtel a déjà une offre active.'], 409); // Conflit
        }
    
        // Créer la nouvelle offre
        $offre = Offre::create($validatedData);
    
        // Retourner la réponse
        return response()->json([
            'message' => 'Offre créée avec succès.',
            'offre' => $offre,
        ], 201);
    }
    

    public function show($id)
    {
        $offre = Offre::with('hotel')->find($id);
        if (!$offre) {
            return response()->json(['message' => 'Offre not found'], 404);
        }
        return response()->json($offre, 200);
    }

    public function update(Request $request, $id)
    {
        $offre = Offre::find($id);
        if (!$offre) {
            return response()->json(['message' => 'Offre not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'prix' => 'integer',
            'attribut1' => 'string',
            'hotel_id' => 'exists:hotels,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $offre->update($validator->validated());
        return response()->json(['message' => 'Offre updated successfully', 'offre' => $offre], 200);
    }

    public function destroy($id)
    {
        $offre = Offre::find($id);
        if (!$offre) {
            return response()->json(['message' => 'Offre not found'], 404);
        }

        $offre->delete();
        return response()->json(['message' => 'Offre deleted successfully'], 200);
    }

    public function getOfferForHotel($hotelId)
{
    // Récupérer l'offre active pour l'hôtel donné
    $offre = Offre::with('hotel')->where('hotel_id', $hotelId)->first();

    // Vérifier si une offre existe pour cet hôtel
    if (!$offre) {
        return response()->json(['message' => 'Aucune offre active trouvée pour cet hôtel.'], 404);
    }

    // Retourner l'offre de l'hôtel
    return response()->json(['offre' => $offre], 200);
}

public function hasOffer($hotelId)
{
    $hasOffre = Offre::where('hotel_id', $hotelId)->exists();

    return response()->json(['has_offer' => $hasOffre ? 'oui' : 'non'], 200);
}


}
