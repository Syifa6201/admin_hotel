<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $payments = Payment::with([
            'reservation.user',
            'reservation.room'
        ])
        ->latest()
        ->paginate(10);

        return view(
            'admin.payments.index',
            compact('payments')
        );
    }

    public function show(Payment $payment)
    {
        return view(
            'admin.payments.show',
            compact('payment')
        );
    }

    public function update(Request $request, Payment $payment)
    {
        $payment->update([

            'status'=>$request->status,

            'note'=>$request->note,

            'paid_at'=>now()

        ]);

        if($request->status=="Paid"){

            $payment->reservation->update([

                'status'=>'Confirmed'

            ]);

        }

        return back()->with(
            'success',
            'Status pembayaran berhasil diperbarui.'
        );
    }
}