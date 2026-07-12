@extends('admin.layouts.app')

@section('title','Tambah Kamar')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">

            Tambah Kamar

        </h1>

        <ul class="breadcrumb">

            <li>Data Kamar</li>

            <li>Tambah</li>

        </ul>

    </div>

</div>

<div class="dashboard-card">

    <form
        action="{{ route('admin.rooms.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @include('admin.rooms.form')

    </form>

</div>

@endsection