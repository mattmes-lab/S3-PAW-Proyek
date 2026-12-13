@extends('app') // pindahan penting

@section('content')
    <h3>Tambah Armada</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('armada.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Jenis Armada</label>
            <input type="text" name="jenis_armada" class="form-control" value="{{ old('jenis_armada') }}">
        </div>
        <div class="mb-3">
            <label>Nomor Seri</label>
            <input type="text" name="nomor_seri" class="form-control" value="{{ old('nomor_seri') }}">
        </div>
        <div class="mb-3">
            <label>Kapasitas</label>
            <input type="text" name="kapasitas" class="form-control" value="{{ old('kapasitas') }}">
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-select">
                <option value="">-- Pilih Status --</option>
                <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Digunakan" {{ old('status') == 'Digunakan' ? 'selected' : '' }}>Digunakan</option>
                <option value="Perawatan" {{ old('status') == 'Perawatan' ? 'selected' : '' }}>Perawatan</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Jadwal Rawat</label>
            <input type="date" name="jadwal_rawat" class="form-control" value="{{ old('jadwal_rawat') }}">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('armada.index') }}" class="btn btn-secondary">Batal</a>
    </form>
@endsection
