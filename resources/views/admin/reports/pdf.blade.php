<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<style>

body{

font-family:DejaVu Sans;

font-size:12px;

}

table{

width:100%;

border-collapse:collapse;

}

th,td{

border:1px solid #000;

padding:8px;

}

th{

background:#f2f2f2;

}

h2{

text-align:center;

}

</style>

</head>

<body>

<h2>

Laporan Reservasi Hotel

</h2>

<table>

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

@foreach($reports as $r)

<tr>

<td>{{ $r->booking_code }}</td>

<td>{{ $r->user->name }}</td>

<td>{{ $r->room->room_number }}</td>

<td>{{ $r->check_in }}</td>

<td>{{ $r->check_out }}</td>

<td>Rp {{ number_format($r->total_price,0,',','.') }}</td>

<td>{{ $r->status }}</td>

</tr>

@endforeach

</tbody>

</table>

</body>

</html>