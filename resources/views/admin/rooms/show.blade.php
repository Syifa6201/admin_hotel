@extends('admin.layouts.app')

@section('title','Detail Reservasi')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">

            Detail Reservasi

        </h1>

        <ul class="breadcrumb">

            <li>Reservasi</li>

            <li>Detail</li>

        </ul>

    </div>

</div>

<div class="row">

    <div class="col-lg-8">

        <div class="dashboard-card">

            <h4 class="mb-4">

                Informasi Booking

            </h4>

            <table class="table">

                <tr>

                    <th width="220">

                        Kode Booking

                    </th>

                    <td>

                        {{ $reservation->booking_code }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Nama Pelanggan

                    </th>

                    <td>

                        {{ $reservation->user->name }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Email

                    </th>

                    <td>

                        {{ $reservation->user->email }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Nomor Kamar

                    </th>

                    <td>

                        {{ $reservation->room->room_number }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Tipe Kamar

                    </th>

                    <td>

                        {{ $reservation->room->room_type }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Check In

                    </th>

                    <td>

                        {{ $reservation->check_in }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Check Out

                    </th>

                    <td>

                        {{ $reservation->check_out }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Jumlah Tamu

                    </th>

                    <td>

                        {{ $reservation->guest }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Total Pembayaran

                    </th>

                    <td>

                        <strong>

                            Rp {{ number_format($reservation->total_price,0,',','.') }}

                        </strong>

                    </td>

                </tr>

            </table>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="dashboard-card">

            <h4 class="mb-4">

                Status Reservasi

            </h4>

            <form

                method="POST"

                action="{{ route('admin.reservations.update',$reservation) }}">

                @csrf

                @method('PUT')

                <div class="mb-4">

                    <label>

                        Status

                    </label>

                    <select

                        class="form-select"

                        name="status">

                        @foreach([

                        'Pending',

                        'Confirmed',

                        'Check In',

                        'Check Out',

                        'Cancelled'

                        ] as $status)

                        <option

                        value="{{ $status }}"

                        @selected($reservation->status==$status)>

                        {{ $status }}

                        </option>

                        @endforeach

                    </select>

                </div>

                <div class="mb-4">

                    <label>

                        Catatan

                    </label>

                    <textarea

                    class="form-control"

                    rows="5"

                    name="note">{{ $reservation->note }}</textarea>

                </div>

                <button

                    class="btn btn-primary w-100">

                    Simpan Perubahan

                </button>

            </form>

        </div>

    </div>

</div>

@endsection