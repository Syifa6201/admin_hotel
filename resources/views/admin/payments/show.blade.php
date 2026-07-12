@extends('admin.layouts.app')

@section('title','Detail Pembayaran')

@section('content')

<div class="page-header">

<h1 class="page-title">

Detail Pembayaran

</h1>

</div>

<div class="row">

<div class="col-lg-8">

<div class="dashboard-card">

<table class="table">

<tr>

<th>Kode Pembayaran</th>

<td>{{ $payment->payment_code }}</td>

</tr>

<tr>

<th>Kode Booking</th>

<td>{{ $payment->reservation->booking_code }}</td>

</tr>

<tr>

<th>Pelanggan</th>

<td>{{ $payment->reservation->user->name }}</td>

</tr>

<tr>

<th>Nominal</th>

<td>

Rp {{ number_format($payment->amount,0,',','.') }}

</td>

</tr>

<tr>

<th>Metode</th>

<td>

{{ $payment->payment_method }}

</td>

</tr>

<tr>

<th>Bukti Pembayaran</th>

<td>

@if($payment->proof)

<img

src="{{ asset('storage/'.$payment->proof) }}"

class="img-fluid rounded"

style="max-width:400px">

@else

Tidak ada bukti.

@endif

</td>

</tr>

</table>

</div>

</div>

<div class="col-lg-4">

<div class="dashboard-card">

<form

method="POST"

action="{{ route('admin.payments.update',$payment) }}">

@csrf

@method('PUT')

<div class="mb-3">

<label>Status</label>

<select

class="form-select"

name="status">

<option value="Pending">

Pending

</option>

<option value="Paid">

Paid

</option>

<option value="Rejected">

Rejected

</option>

</select>

</div>

<div class="mb-3">

<label>Catatan</label>

<textarea

class="form-control"

rows="5"

name="note"></textarea>

</div>

<button

class="btn btn-primary w-100">

Simpan

</button>

</form>

</div>

</div>

</div>

@endsection