<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = ['client_id', 'chambre_id', 'date_debut', 'date_fin','status'];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class,"hotel_id");
    }

    public function chambre()
    {
        return $this->belongsTo(Chambre::class,'chambre_id');
    }

    public function confirmer()
    {
        $this->status = 'confirmee';
        $this->save();
    }

    public function annulerReservation()
    {
        $this->status = 'annulee';
        $this->save();
    }
}



