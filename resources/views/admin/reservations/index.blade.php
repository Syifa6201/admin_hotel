@extends('admin.layouts.app')

@section('title','Reservasi')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">

            Reservasi

        </h1>

        <ul class="breadcrumb">

            <li>Dashboard</li>

            <li>Reservasi</li>

        </ul>

    </div>

</div>

{{-- Statistik --}}

<div class="row g-4 mb-4">

<div class="col-md-3">

<div class="summary-card blue">

<div class="summary-content">

<small>Total Reservasi</small>

<h2>

{{ $reservations->total() }}

</h2>

</div>

<div class="summary-icon">

<i class="bi bi-calendar-check-fill"></i>

</div>

</div>

</div>

<div class="col-md-3">

<div class="summary-card green">

<div class="summary-content">

<small>Confirmed</small>

<h2>

{{ $reservations->where('status','Confirmed')->count() }}

</h2>

</div>

<div class="summary-icon">

<i class="bi bi-check-circle-fill"></i>

</div>

</div>

</div>

<div class="col-md-3">

<div class="summary-card orange">

<div class="summary-content">

<small>Pending</small>

<h2>

{{ $reservations->where('status','Pending')->count() }}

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

<small>Check In</small>

<h2>

{{ $reservations->where('status','Check In')->count() }}

</h2>

</div>

<div class="summary-icon">

<i class="bi bi-box-arrow-in-right"></i>

</div>

</div>

</div>

</div>

{{-- Filter --}}

<div class="dashboard-card mb-4">

<form method="GET">

<div class="row">

<div class="col-md-5">

<input

class="form-control"

name="search"

placeholder="Cari kode booking atau pelanggan"

value="{{ request('search') }}">

</div>

<div class="col-md-3">

<select

name="status"

class="form-select">

<option value="">

Semua Status

</option>

<option value="Pending">

Pending

</option>

<option value="Confirmed">

Confirmed

</option>

<option value="Check In">

Check In

</option>

<option value="Check Out">

Check Out

</option>

<option value="Cancelled">

Cancelled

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

href="{{ route('admin.reservations.index') }}"

class="btn btn-secondary w-100">

Reset

</a>

</div>

</div>

</form>

</div>

<div class="dashboard-card">

<div class="table-responsive">

<table class="table align-middle table-hover">

<thead>

<tr>

<th>Kode</th>

<th>Pelanggan</th>

<th>Kamar</th>

<th>Check In</th>

<th>Check Out</th>

<th>Total</th>

<th>Status</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

@forelse($reservations as $reservation)

<tr>

<td>

{{ $reservation->booking_code }}

</td>

<td>

{{ $reservation->user->name }}

</td>

<td>

{{ $reservation->room->room_number }}

</td>

<td>

{{ $reservation->check_in }}

</td>

<td>

{{ $reservation->check_out }}

</td>

<td>

Rp {{ number_format($reservation->total_price,0,',','.') }}

</td>

<td>

@if($reservation->status=="Pending")

<span class="badge bg-warning text-dark">

Pending

</span>

@elseif($reservation->status=="Confirmed")

<span class="badge bg-success">

Confirmed

</span>

@elseif($reservation->status=="Check In")

<span class="badge bg-primary">

Check In

</span>

@elseif($reservation->status=="Check Out")

<span class="badge bg-secondary">

Check Out

</span>

@else

<span class="badge bg-danger">

Cancelled

</span>

@endif

</td>

<td>

<a

href="{{ route('admin.reservations.show',$reservation) }}"

class="btn btn-info btn-sm">

<i class="bi bi-eye"></i>

</a>

<a

href="{{ route('admin.reservations.edit',$reservation) }}"

class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

</a>

</td>

</tr>

@empty

<tr>

<td colspan="8"

class="text-center">

Belum ada reservasi.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="mt-3">

{{ $reservations->links() }}

</div>

</div>

@endsection