@extends('admin.layouts.app')

@section('title','Pengaturan')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">

            Pengaturan

        </h1>

        <ul class="breadcrumb">

            <li>Dashboard</li>

            <li>Pengaturan</li>

        </ul>

    </div>

</div>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">

@csrf

<div class="row">

<div class="col-lg-8">

<div class="dashboard-card">

<h5 class="mb-4">

Informasi Hotel

</h5>

<div class="mb-3">

<label class="form-label">

Nama Hotel

</label>

<input
type="text"
class="form-control"
value="Hotel Booking Management">

</div>

<div class="mb-3">

<label class="form-label">

Alamat

</label>

<textarea
class="form-control"
rows="3">Jl. Contoh No.123</textarea>

</div>

<div class="row">

<div class="col-md-6">

<label class="form-label">

Email

</label>

<input
type="email"
class="form-control"
value="hotel@email.com">

</div>

<div class="col-md-6">

<label class="form-label">

Telepon

</label>

<input
type="text"
class="form-control"
value="08123456789">

</div>

</div>

</div>

<div class="dashboard-card mt-4">

<h5 class="mb-4">

Pengaturan Sistem

</h5>

<div class="mb-3">

<label>

Mata Uang

</label>

<select class="form-select">

<option>IDR</option>

<option>USD</option>

</select>

</div>

<div class="mb-3">

<label>

Zona Waktu

</label>

<select class="form-select">

<option>Asia/Jakarta</option>

<option>Asia/Makassar</option>

<option>Asia/Jayapura</option>

</select>

</div>

<div class="form-check form-switch">

<input
class="form-check-input"
type="checkbox"
checked>

<label class="form-check-label">

Aktifkan Notifikasi Email

</label>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="dashboard-card">

<h5 class="mb-4">

Logo Hotel

</h5>

<div class="text-center mb-4">

<img
src="https://placehold.co/220x160?text=LOGO"
class="img-fluid rounded">

</div>

<input
type="file"
class="form-control">

</div>

<div class="dashboard-card mt-4">

<h5 class="mb-3">

Tentang Sistem

</h5>

<table class="table">

<tr>

<th>Versi</th>

<td>1.0.0</td>

</tr>

<tr>

<th>Laravel</th>

<td>13</td>

</tr>

<tr>

<th>PHP</th>

<td>8.3</td>

</tr>

<tr>

<th>Status</th>

<td>

<span class="badge bg-success">

Online

</span>

</td>

</tr>

</table>

</div>

</div>

</div>

<div class="text-end mt-4">

<button class="btn btn-primary btn-lg">

<i class="bi bi-check-circle"></i>

Simpan Pengaturan

</button>

</div>

</form>

@endsection