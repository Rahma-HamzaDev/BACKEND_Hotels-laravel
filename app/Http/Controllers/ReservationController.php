<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Chambre;
use App\Models\Hotel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;



class ReservationController extends Controller
{
    public function index()
    {
        try {
            $reservations = Reservation::with('client', 'chambre.hotel')->get();
            return response()->json($reservations, 200);
        } catch (\Exception $e) {
            return response()->json("Sélection impossible {$e->getMessage()}");
        }
    }
    


    public function store(Request $request)
    {
        try {
            // Vérification des champs requis
            if (
                !$request->filled(['client_id', 'chambre_id', 'date_debut', 'date_fin'])
            ) {
                return response()->json(['message' => 'Tous les champs sont requis'], 400);
            }
    
            // Vérifie que les IDs existent bien
            $client = User::find($request->input('client_id'));
            $chambre = Chambre::find($request->input('chambre_id'));
    
            if (!$client  || !$chambre) {
                return response()->json(['message' => 'Client ou chambre introuvable'], 404);
            }
    
            // Vérifie que la chambre est disponible
            if ($chambre->disponibilite !== 'disponible') {
                return response()->json(['message' => 'Chambre non disponible'], 400);
            }
    
            // Vérifie les dates
            $dateDebut = $request->input('date_debut');
            $dateFin = $request->input('date_fin');
    
            if (!strtotime($dateDebut) || !strtotime($dateFin)) {
                return response()->json(['message' => 'Dates invalides'], 400);
            }
    
            if ($dateFin <= $dateDebut) {
                return response()->json(['message' => 'La date de fin doit être après la date de début'], 400);
            }
    
            // Création de la réservation
            $reservation = new Reservation([
                'client_id' => $request->input('client_id'),
                'chambre_id' => $request->input('chambre_id'),
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
                'status' => 'en_attente', // Valeur par défaut
            ]);
    
            $reservation->save();
    
            // Mise à jour de la chambre
            $chambre->disponibilite = 'reserve';
            $chambre->save();
    
            return response()->json([
                'message' => 'Réservation créée avec succès',
                'reservation' => $reservation
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Une erreur est survenue',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    

    public function show($id)
    {
        try {
            $reservation = Reservation::with('client', 'chambre.hotel')->find($id);
    
            if (!$reservation) {
                return response()->json(['message' => 'Réservation introuvable'], 404);
            }
    
            return response()->json($reservation, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la récupération de la réservation',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    

    public function confirmer($id)
    {
        $reservation = Reservation::find($id);
        if (!$reservation) {
            return response()->json(['message' => 'Reservation not found'], 404);
        }

        $reservation->confirmer();
        return response()->json(['message' => 'Reservation confirmed', 'reservation' => $reservation], 200);
    }

    public function annuler($id)
    {
        $reservation = Reservation::find($id);
        if (!$reservation) {
            return response()->json(['message' => 'Reservation not found'], 404);
        }

        $reservation->annulerReservation();
        $chambre = Chambre::find($reservation->chambre_id);
        $chambre->disponibilite = 'disponible';
        $chambre->save();

        return response()->json(['message' => 'Reservation cancelled', 'reservation' => $reservation], 200);
    }

    
    public function reservationsByUser($userId)
    {
        try {
            // Vérifier si l'utilisateur existe
            $user = User::find($userId);
    
            if (!$user) {
                return response()->json(['message' => 'Utilisateur introuvable'], 404);
            }
    
            // Récupérer toutes les réservations de cet utilisateur
            $reservations = Reservation::with('client', 'chambre.hotel')
                ->where('client_id', $userId)  // Utiliser l'ID de l'utilisateur passé en paramètre
                ->get();
    
            // Vérifier si l'utilisateur n'a pas de réservations
            if ($reservations->isEmpty()) {
                return response()->json(['message' => 'Aucune réservation trouvée'], 404);
            }
    
            return response()->json($reservations, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => "Sélection impossible {$e->getMessage()}"], 500);
        }
    }
    

public function destroy($id)
{
    $reservation = Reservation::find($id);

    if (!$reservation) {
        return response()->json(['message' => 'Réservation introuvable'], 404);
    }

    // Rendre la chambre disponible
    $chambre = Chambre::find($reservation->chambre_id);
    if ($chambre) {
        $chambre->disponibilite = 'disponible';
        $chambre->save();
    }

    // Supprimer la réservation
    $reservation->delete();

    return response()->json(['message' => 'Réservation supprimée avec succès'], 200);
}



        public function getStatistics()
    {
        // Nombre total de réservations
        $totalReservations = Reservation::count();
    
        // Réservations ce mois-ci
        $monthlyReservations = Reservation::whereMonth('date_debut', now()->month)
            ->whereYear('date_debut', now()->year)
            ->count();
    
        // Nombre total d'utilisateurs
        $totalUsers = User::count();
    
        // Statistiques des chambres par disponibilité
        $totalChambres = Chambre::count();
        $disponibleChambres = Chambre::where('disponibilite', 'disponible')->count();
        $reserveeChambres = Chambre::where('disponibilite', 'reservee')->count();
    
        $chambreStats = [
            'total' => $totalChambres,
            'disponible' => $disponibleChambres,
            'reservee' => $reserveeChambres,
            'percentages' => [
                'disponible' => $totalChambres > 0 ? round(($disponibleChambres / $totalChambres) * 100, 2) : 0,
                'reservee' => $totalChambres > 0 ? round(($reserveeChambres / $totalChambres) * 100, 2) : 0,
            ],
        ];
    
        // Réservations par jour de la semaine
        $reservationsByDay = Reservation::selectRaw('DAYNAME(date_debut) as day, COUNT(*) as total')
            ->groupBy('day')
            ->orderByRaw('FIELD(DAYNAME(date_debut), "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday")')
            ->get()
            ->pluck('total', 'day');
    
        $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $reservationsByDay = collect($daysOfWeek)->mapWithKeys(function ($day) use ($reservationsByDay) {
            return [$day => $reservationsByDay->get($day, 0)];
        });
    
        // Réservations par mois
        $reservationsByMonth = Reservation::selectRaw('MONTHNAME(date_debut) as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderByRaw('MONTH(date_debut)')
            ->get()
            ->pluck('total', 'month');
    
        $months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        $reservationsByMonth = collect($months)->mapWithKeys(function ($month) use ($reservationsByMonth) {
            return [$month => $reservationsByMonth->get($month, 0)];
        });
    
        // Statut des réservations
        $reservationStatus = [
            'en_attente' => Reservation::where('status', 'en_attente')->count(),
            'confirmee' => Reservation::where('status', 'confirmee')->count(),
            'annulee' => Reservation::where('status', 'annulee')->count(),
        ];
    
        return response()->json([
            'total_reservations' => $totalReservations,
            'monthly_reservations' => $monthlyReservations,
            'total_users' => $totalUsers,
            'chambre_stats' => $chambreStats,
            'reservations_by_day' => $reservationsByDay,
            'reservations_by_month' => $reservationsByMonth,
            'reservation_status' => $reservationStatus,
        ]);
    }



}
