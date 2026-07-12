<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['user','room']);

        if($request->search){

            $query->where('booking_code','like','%'.$request->search.'%')
                  ->orWhereHas('user',function($q) use($request){

                        $q->where('name','like','%'.$request->search.'%');

                  });

        }

        if($request->status){

            $query->where('status',$request->status);

        }

        $reservations = $query
            ->latest()
            ->paginate(10);

        return view(
            'admin.reservations.index',
            compact('reservations')
        );
    }

    public function show(Reservation $reservation)
{
    return view(
        'admin.reservations.show',
        compact('reservation')
    );
}

    public function edit(Reservation $reservation)
    {
        return view(
            'admin.reservations.edit',
            compact('reservation')
        );
    }

    public function update(Request $request, Reservation $reservation)
    {
        $reservation->update([

            'status'=>$request->status,

            'note'=>$request->note

        ]);

        return back()->with(
            'success',
            'Reservasi berhasil diperbarui.'
        );
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return back()->with(
            'success',
            'Reservasi berhasil dihapus.'
        );
    }
}