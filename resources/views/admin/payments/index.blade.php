@extends('admin.layouts.app')

@section('title','Pembayaran')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">

            Pembayaran

        </h1>

        <ul class="breadcrumb">

            <li>Dashboard</li>

            <li>Pembayaran</li>

        </ul>

    </div>

</div>

<div class="row g-4 mb-4">

    <div class="col-md-3">

        <div class="summary-card blue">

            <div class="summary-content">

                <small>Total Pembayaran</small>

                <h2>{{ $payments->total() }}</h2>

            </div>

            <div class="summary-icon">

                <i class="bi bi-credit-card"></i>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="summary-card green">

            <div class="summary-content">

                <small>Paid</small>

                <h2>

                    {{ $payments->where('status','Paid')->count() }}

                </h2>

            </div>

            <div class="summary-icon">

                <i class="bi bi-check-circle"></i>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="summary-card orange">

            <div class="summary-content">

                <small>Pending</small>

                <h2>

                    {{ $payments->where('status','Pending')->count() }}

                </h2>

            </div>

            <div class="summary-icon">

                <i class="bi bi-hourglass-split"></i>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="summary-card purple">

            <div class="summary-content">

                <small>Rejected</small>

                <h2>

                    {{ $payments->where('status','Rejected')->count() }}

                </h2>

            </div>

            <div class="summary-icon">

                <i class="bi bi-x-circle"></i>

            </div>

        </div>

    </div>

</div>

<div class="dashboard-card mb-4">

<form method="GET">

<div class="row">

<div class="col-md-5">

<input

type="text"

name="search"

class="form-control"

placeholder="Cari kode pembayaran..."

value="{{ request('search') }}">

</div>

<div class="col-md-3">

<select

name="status"

class="form-select">

<option value="">

Semua Status

</option>

<option value="Paid">

Paid

</option>

<option value="Pending">

Pending

</option>

<option value="Rejected">

Rejected

</option>

</select>

</div>

<div class="col-md-2">

<button class="btn btn-primary w-100">

Cari

</button>

</div>

<div class="col-md-2">

<a

href="{{ route('admin.payments.index') }}"

class="btn btn-secondary w-100">

Reset

</a>

</div>

</div>

</form>

</div>

<div class="dashboard-card">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>Kode</th>

<th>Booking</th>

<th>Pelanggan</th>

<th>Nominal</th>

<th>Metode</th>

<th>Status</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

@forelse($payments as $payment)

<tr>

<td>

{{ $payment->payment_code }}

</td>

<td>

{{ $payment->reservation->booking_code }}

</td>

<td>

{{ $payment->reservation->user->name }}

</td>

<td>

Rp {{ number_format($payment->amount,0,',','.') }}

</td>

<td>

{{ $payment->payment_method }}

</td>

<td>

@if($payment->status=="Paid")

<span class="badge bg-success">

Paid

</span>

@elseif($payment->status=="Pending")

<span class="badge bg-warning text-dark">

Pending

</span>

@else

<span class="badge bg-danger">

Rejected

</span>

@endif

</td>

<td>

<a

href="{{ route('admin.payments.show',$payment) }}"

class="btn btn-info btn-sm">

<i class="bi bi-eye"></i>

</a>

</td>

</tr>

@empty

<tr>

<td colspan="7"

class="text-center">

Belum ada pembayaran.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="mt-3">

{{ $payments->links() }}

</div>

</div>

@endsection