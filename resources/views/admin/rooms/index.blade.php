@extends('admin.layouts.app')

@section('title','Data Kamar')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">
            Data Kamar
        </h1>

        <ul class="breadcrumb">
            <li>Dashboard</li>
            <li>Data Kamar</li>
        </ul>

    </div>

    <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>

        Tambah Kamar

    </a>

</div>

{{-- Statistik --}}

<div class="row g-4 mb-4">

    <div class="col-md-3">

        <div class="summary-card blue">

            <div class="summary-content">

                <small>Total Kamar</small>

                <h2>{{ $rooms->count() }}</h2>

            </div>

            <div class="summary-icon">

                <i class="bi bi-door-open-fill"></i>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="summary-card green">

            <div class="summary-content">

                <small>Available</small>

                <h2>

                    {{ $rooms->where('status','Available')->count() }}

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

                <small>Occupied</small>

                <h2>

                    {{ $rooms->where('status','Occupied')->count() }}

                </h2>

            </div>

            <div class="summary-icon">

                <i class="bi bi-person-fill"></i>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="summary-card purple">

            <div class="summary-content">

                <small>Maintenance</small>

                <h2>

                    {{ $rooms->where('status','Maintenance')->count() }}

                </h2>

            </div>

            <div class="summary-icon">

                <i class="bi bi-tools"></i>

            </div>

        </div>

    </div>

</div>

{{-- Search --}}

<div class="dashboard-card mb-4">

<form method="GET">

<div class="row">

<div class="col-md-5">

<input

class="form-control"

name="search"

placeholder="Cari nomor kamar atau tipe kamar..."

value="{{ request('search') }}">

</div>

<div class="col-md-3">

<select

class="form-select"

name="status">

<option value="">Semua Status</option>

<option

value="Available"

{{ request('status')=='Available'?'selected':'' }}>

Available

</option>

<option

value="Occupied"

{{ request('status')=='Occupied'?'selected':'' }}>

Occupied

</option>

<option

value="Maintenance"

{{ request('status')=='Maintenance'?'selected':'' }}>

Maintenance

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

href="{{ route('admin.rooms.index') }}"

class="btn btn-secondary w-100">

Reset

</a>

</div>

</div>

</form>

</div>

{{-- Table --}}

<div class="dashboard-card">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>No</th>

<th>Foto</th>

<th>No Kamar</th>

<th>Tipe</th>

<th>Kapasitas</th>

<th>Harga</th>

<th>Status</th>

<th width="180">

Aksi

</th>

</tr>

</thead>

<tbody>

@forelse($rooms as $room)

<tr>

<td>

{{ $loop->iteration }}

</td>

<td>

@if($room->image)

<img

src="{{ asset('storage/'.$room->image) }}"

width="70"

class="rounded">

@else

<img

src="https://placehold.co/70x70"

class="rounded">

@endif

</td>

<td>

<strong>

{{ $room->room_number }}

</strong>

</td>

<td>

{{ $room->room_type }}

</td>

<td>

{{ $room->capacity }} Orang

</td>

<td>

Rp {{ number_format($room->price,0,',','.') }}

</td>

<td>

@if($room->status=="Available")

<span class="badge bg-success">

Available

</span>

@elseif($room->status=="Occupied")

<span class="badge bg-warning text-dark">

Occupied

</span>

@else

<span class="badge bg-danger">

Maintenance

</span>

@endif

</td>

<td>

<a

href="{{ route('admin.rooms.edit',$room) }}"

class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

</a>

<form

action="{{ route('admin.rooms.destroy',$room) }}"

method="POST"

class="d-inline">

@csrf

@method('DELETE')

<button

onclick="return confirm('Hapus kamar ini?')"

class="btn btn-danger btn-sm">

<i class="bi bi-trash"></i>

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="8" class="text-center py-5">

Belum ada data kamar.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="mt-3">

{{ $rooms->links() }}

</div>

</div>

@endsection