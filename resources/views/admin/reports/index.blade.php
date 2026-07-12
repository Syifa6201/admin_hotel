@extends('admin.layouts.app')

@section('title','Laporan')

@section('content')

<div class="page-header">

<div>

<h1 class="page-title">

Laporan Reservasi

</h1>

<ul class="breadcrumb">

<li>Dashboard</li>

<li>Laporan</li>

</ul>

</div>

<a
href="{{ route('admin.reports.pdf') }}"
class="btn btn-danger">

<i class="bi bi-file-earmark-pdf"></i>

Export PDF

</a>

</div>

<div class="dashboard-card mb-4">

<form method="GET">

<div class="row">

<div class="col-md-3">

<label>Dari</label>

<input
type="date"
name="from"
class="form-control">

</div>

<div class="col-md-3">

<label>Sampai</label>

<input
type="date"
name="to"
class="form-control">

</div>

<div class="col-md-3">

<label>Status</label>

<select
name="status"
class="form-select">

<option value="">Semua</option>

<option>Pending</option>

<option>Confirmed</option>

<option>Check In</option>

<option>Check Out</option>

<option>Cancelled</option>

</select>

</div>

<div class="col-md-3 d-flex align-items-end">

<button class="btn btn-primary w-100">

Filter

</button>

</div>

</div>

</form>

</div>

<div class="dashboard-card">

<div class="table-responsive">

<table class="table table-hover">

<thead>

<tr>

<th>Kode</th>

<th>Pelanggan</th>

<th>Kamar</th>

<th>Check In</th>

<th>Check Out</th>

<th>Total</th>

<th>Status</th>

</tr>

</thead>

<tbody>

@foreach($reports as $report)

<tr>

<td>

{{ $report->booking_code }}

</td>

<td>

{{ $report->user->name }}

</td>

<td>

{{ $report->room->room_number }}

</td>

<td>

{{ $report->check_in }}

</td>

<td>

{{ $report->check_out }}

</td>

<td>

Rp {{ number_format($report->total_price,0,',','.') }}

</td>

<td>

{{ $report->status }}

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

<div class="mt-3">

{{ $reports->links() }}

</div>

</div>

@endsection