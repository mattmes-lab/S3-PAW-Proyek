@extends('app')

@section('content')
    <h3>Edit Armada</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('armada.update', $armada->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Jenis Armada</label>
            <input type="text" name="jenis_armada" class="form-control" value="{{ old('jenis_armada', $armada->jenis_armada) }}">
        </div>
        <div class="mb-3">
            <label>Nomor Seri</label>
            <input type="text" name="nomor_seri" class="form-control" value="{{ old('nomor_seri', $armada->nomor_seri) }}">
        </div>
        <div class="mb-3">
            <label>Kapasitas</label>
            <input type="text" name="kapasitas" class="form-control" value="{{ old('kapasitas', $armada->kapasitas) }}">
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-select">
                <option value="Tersedia" {{ old('status', $armada->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Digunakan" {{ old('status', $armada->status) == 'Digunakan' ? 'selected' : '' }}>Digunakan</option>
                <option value="Perawatan" {{ old('status', $armada->status) == 'Perawatan' ? 'selected' : '' }}>Perawatan</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Jadwal Rawat</label>
            <input type="date" name="jadwal_rawat" class="form-control" value="{{ old('jadwal_rawat', $armada->jadwal_rawat) }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('armada.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
