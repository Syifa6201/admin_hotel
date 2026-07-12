@extends('admin.layouts.app')

@section('title','Pelanggan')

@section('content')

<div class="page-header">

<div>

<h1 class="page-title">

Pelanggan

</h1>

<ul class="breadcrumb">

<li>Dashboard</li>

<li>Pelanggan</li>

</ul>

</div>

</div>

<div class="dashboard-card mb-4">

<form>

<div class="row">

<div class="col-md-10">

<input

class="form-control"

name="search"

placeholder="Cari nama pelanggan..."

value="{{ request('search') }}">

</div>

<div class="col-md-2">

<button class="btn btn-primary w-100">

Cari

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

<th>No</th>

<th>Nama</th>

<th>Email</th>

<th>Tanggal Daftar</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

@foreach($customers as $customer)

<tr>

<td>

{{ $loop->iteration }}

</td>

<td>

{{ $customer->name }}

</td>

<td>

{{ $customer->email }}

</td>

<td>

{{ $customer->created_at->format('d M Y') }}

</td>

<td>

<a

href="{{ route('admin.customers.show',$customer) }}"

class="btn btn-info btn-sm">

<i class="bi bi-eye"></i>

</a>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

{{ $customers->links() }}

</div>

@endsection