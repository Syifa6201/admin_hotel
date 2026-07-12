<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if($request->search){

            $query->where('name','like','%'.$request->search.'%')
                  ->orWhere('email','like','%'.$request->search.'%');

        }

        $customers = $query
            ->latest()
            ->paginate(10);

        return view(
            'admin.customers.index',
            compact('customers')
        );
    }

    public function show(User $customer)
    {
        $customer->load([
            'reservations.room',
            'reservations.payment'
        ]);

        return view(
            'admin.customers.show',
            compact('customer')
        );
    }
}