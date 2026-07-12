<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['user','room']);

        if($request->filled('from')){

            $query->whereDate('check_in','>=',$request->from);

        }

        if($request->filled('to')){

            $query->whereDate('check_out','<=',$request->to);

        }

        if($request->filled('status')){

            $query->where('status',$request->status);

        }

        $reports = $query->latest()->paginate(10);

        return view(
            'admin.reports.index',
            compact('reports')
        );
    }

    public function pdf(Request $request)
    {
        $reports = Reservation::with(['user','room'])
                    ->latest()
                    ->get();

        $pdf = Pdf::loadView(
            'admin.reports.pdf',
            compact('reports')
        );

        return $pdf->download('laporan-reservasi.pdf');
    }
}