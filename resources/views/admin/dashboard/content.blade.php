<div class="container-fluid">

    {{-- Summary Card --}}
    <div class="row g-4 mb-4">

        @include('admin.dashboard.statistics')

    </div>

    {{-- Charts --}}
    <div class="row g-4 mb-4">

        <div class="col-xl-8">

            @include('admin.dashboard.charts')

        </div>

        <div class="col-xl-4">

            @include('admin.dashboard.today-summary')

        </div>

    </div>

    {{-- Bottom Section --}}
    <div class="row g-4">

        <div class="col-xl-8">

            @include('admin.dashboard.reservation-table')

        </div>

        <div class="col-xl-4">

            @include('admin.dashboard.room-status')

        </div>

    </div>

</div>