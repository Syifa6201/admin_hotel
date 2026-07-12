@extends('admin.layouts.app')

@section('title','Detail Pelanggan')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">

            Detail Pelanggan

        </h1>

        <ul class="breadcrumb">

            <li>Pelanggan</li>

            <li>Detail</li>

        </ul>

    </div>

    <a href="{{ route('admin.customers.index') }}"
       class="btn btn-secondary">

        <i class="bi bi-arrow-left"></i>

        Kembali

    </a>

</div>

<div class="row">

    <!-- Profil -->

    <div class="col-lg-4">

        <div class="dashboard-card text-center">

            <img
                src="https://ui-avatars.com/api/?name={{ urlencode($customer->name) }}&background=2563eb&color=ffffff&size=150"
                class="rounded-circle mb-3"
                width="120">

            <h4>{{ $customer->name }}</h4>

            <p class="text-muted">

                {{ $customer->email }}

            </p>

            <hr>

            <table class="table">

                <tr>

                    <th>Bergabung</th>

                    <td>

                        {{ $customer->created_at->format('d M Y') }}

                    </td>

                </tr>

                <tr>

                    <th>Total Reservasi</th>

                    <td>

                        {{ $customer->reservations->count() }}

                    </td>

                </tr>

                <tr>

                    <th>Total Transaksi</th>

                    <td>

                        Rp {{ number_format($customer->reservations->sum('total_price'),0,',','.') }}

                    </td>

                </tr>

            </table>

        </div>

    </div>

    <!-- Riwayat -->

    <div class="col-lg-8">

        <div class="dashboard-card">

            <div class="dashboard-card-header">

                <h5>

                    Riwayat Reservasi

                </h5>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>Kode Booking</th>

                            <th>Kamar</th>

                            <th>Check In</th>

                            <th>Check Out</th>

                            <th>Total</th>

                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                    @forelse($customer->reservations as $reservation)

                        <tr>

                            <td>

                                {{ $reservation->booking_code }}

                            </td>

                            <td>

                                {{ optional($reservation->room)->room_number }}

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

                                @switch($reservation->status)

                                    @case('Pending')

                                        <span class="badge bg-warning text-dark">

                                            Pending

                                        </span>

                                        @break

                                    @case('Confirmed')

                                        <span class="badge bg-success">

                                            Confirmed

                                        </span>

                                        @break

                                    @case('Check In')

                                        <span class="badge bg-primary">

                                            Check In

                                        </span>

                                        @break

                                    @case('Check Out')

                                        <span class="badge bg-secondary">

                                            Check Out

                                        </span>

                                        @break

                                    @default

                                        <span class="badge bg-danger">

                                            Cancelled

                                        </span>

                                @endswitch

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center py-4">

                                Belum ada riwayat reservasi.

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection