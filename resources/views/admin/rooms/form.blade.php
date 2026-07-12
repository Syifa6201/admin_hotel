@csrf

<div class="row">

    <div class="col-md-6 mb-4">

        <label class="form-label">
            Nomor Kamar
        </label>

        <input
            type="text"
            name="room_number"
            class="form-control @error('room_number') is-invalid @enderror"
            value="{{ old('room_number', $room->room_number ?? '') }}"
            placeholder="Contoh : A101">

        @error('room_number')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-md-6 mb-4">

        <label class="form-label">
            Tipe Kamar
        </label>

        <select
            name="room_type"
            class="form-select @error('room_type') is-invalid @enderror">

            <option value="">Pilih Tipe</option>

            @php
                $types=[
                    'Standard',
                    'Superior',
                    'Deluxe',
                    'Executive',
                    'Suite',
                    'Family'
                ];
            @endphp

            @foreach($types as $type)

                <option
                    value="{{ $type }}"
                    {{ old('room_type',$room->room_type ?? '')==$type?'selected':'' }}>

                    {{ $type }}

                </option>

            @endforeach

        </select>

    </div>

</div>

<div class="row">

    <div class="col-md-4 mb-4">

        <label class="form-label">

            Kapasitas

        </label>

        <input
            type="number"
            name="capacity"
            class="form-control"
            value="{{ old('capacity',$room->capacity ?? '') }}">

    </div>

    <div class="col-md-4 mb-4">

        <label class="form-label">

            Harga / Malam

        </label>

        <input
            type="number"
            name="price"
            class="form-control"
            value="{{ old('price',$room->price ?? '') }}">

    </div>

    <div class="col-md-4 mb-4">

        <label class="form-label">

            Status

        </label>

        <select
            name="status"
            class="form-select">

            <option value="Available"
            {{ old('status',$room->status ?? '')=="Available"?'selected':'' }}>

                Available

            </option>

            <option value="Occupied"
            {{ old('status',$room->status ?? '')=="Occupied"?'selected':'' }}>

                Occupied

            </option>

            <option value="Maintenance"
            {{ old('status',$room->status ?? '')=="Maintenance"?'selected':'' }}>

                Maintenance

            </option>

        </select>

    </div>

</div>

<div class="mb-4">

    <label class="form-label">

        Foto Kamar

    </label>

    <input
        type="file"
        name="image"
        class="form-control">

</div>

@if(isset($room) && $room->image)

<div class="mb-4">

    <img
        src="{{ asset('storage/'.$room->image) }}"
        width="180"
        class="rounded shadow">

</div>

@endif

<div class="text-end">

    <a
        href="{{ route('admin.rooms.index') }}"
        class="btn btn-secondary">

        Batal

    </a>

    <button
        class="btn btn-primary">

        Simpan

    </button>

</div>