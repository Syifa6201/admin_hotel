@extends('admin.layouts.app')

@section('title','Dashboard')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">

            Dashboard

        </h1>

        <ul class="breadcrumb">

            <li>

                Home

            </li>

            <li>

                Dashboard

            </li>

        </ul>

    </div>

</div>

@include('admin.dashboard.content')

@endsection

@push('scripts')

<script>

new Chart(document.getElementById('bookingChart'),{

type:'line',

data:{

labels:['Jan','Feb','Mar','Apr','Mei','Jun','Jul'],

datasets:[{

label:'Booking',

data:[45,55,48,65,75,68,80],

borderWidth:3,

fill:false,

tension:.4

}]

}

});

new Chart(document.getElementById('incomeChart'),{

type:'bar',

data:{

labels:['Jan','Feb','Mar','Apr','Mei','Jun','Jul'],

datasets:[{

label:'Income',

data:[45,52,47,65,70,66,78]

}]

}

});

</script>

@endpush