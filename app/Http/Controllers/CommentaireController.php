<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CommentaireController extends Controller
{
    public function index()
    {
        $commentaires = Commentaire::with('client', 'hotel')->get();
        return response()->json(['commentaires' => $commentaires], 200);
    }

    public function store(Request $request)
    {
        try {
            $commentaire = new Commentaire([
                'client_id' => $request->input('client_id'),
                'hotel_id' => $request->input('hotel_id'),
                'note' => $request->input('note'),
                'message' => $request->input('message'),
                'statut' => $request->input('statut'),
                'statut' => 'en_attente', // Valeur par défaut
            ]);
            
            $commentaire->save();
            
            return response()->json([
                'message' => 'Commentaire created successfully',
                'commentaire' => $commentaire
            ], 201);
        } catch (\Exception $e) {
            return response()->json("Insertion impossible: {$e->getMessage()}", 500);
        }
    }
    
    public function show($id)
    {
        $commentaire = Commentaire::with('client', 'hotel')->find($id);
        if (!$commentaire) {
            return response()->json(['message' => 'Commentaire not found'], 404);
        }
        return response()->json($commentaire, 200);
    }

    public function update(Request $request, $id)
    {
        $commentaire = Commentaire::find($id);
        if (!$commentaire) {
            return response()->json(['message' => 'Commentaire not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'note' => 'integer|min:1|max:5',
            'message' => 'string',
            'statut' => 'string|in:en attente,publié,rejeté',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $commentaire->update($validator->validated());
        return response()->json(['message' => 'Commentaire updated successfully', 'commentaire' => $commentaire], 200);
    }

    public function destroy($id)
    {
        $commentaire = Commentaire::find($id);
        if (!$commentaire) {
            return response()->json(['message' => 'Commentaire not found'], 404);
        }

        $commentaire->delete();
        return response()->json(['message' => 'Commentaire deleted successfully'], 200);
    }


    public function confirmerCommentaire($id)
{
    $commentaire = Commentaire::find($id);

    if (!$commentaire) {
        return response()->json(['message' => 'Commentaire non trouvé'], 404);
    }

    $commentaire->statut = 'publié';
    $commentaire->save();

    return response()->json([
        'message' => 'Commentaire confirmé avec succès',
        'commentaire' => $commentaire
    ], 200);
}


public function rejeterCommentaire($id)
{
    $commentaire = Commentaire::find($id);

    if (!$commentaire) {
        return response()->json(['message' => 'Commentaire non trouvé'], 404);
    }

    $commentaire->statut = 'rejeté';
    $commentaire->save();

    return response()->json([
        'message' => 'Commentaire rejeté avec succès',
        'commentaire' => $commentaire
    ], 200);
}





}