@extends('admin.layouts.app')

@section('title','Edit Kamar')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">

            Edit Kamar

        </h1>

        <ul class="breadcrumb">

            <li>Data Kamar</li>

            <li>Edit</li>

        </ul>

    </div>

</div>

<div class="dashboard-card">

    <form
        action="{{ route('admin.rooms.update',$room) }}"
        method="POST"
        enctype="multipart/form-data">

        @method('PUT')

        @include('admin.rooms.form')

    </form>

</div>

@endsection