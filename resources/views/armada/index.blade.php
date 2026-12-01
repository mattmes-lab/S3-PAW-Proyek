@extends('app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h3>Daftar Armada</h3>

        {{-- tombol tambah cuma untuk admin --}}
        @if (auth()->user()->role == 'admin')
            <a href="{{ route('armada.create') }}" class="btn btn-primary">Tambah Armada</a>
        @endif
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis</th>
                <th>Nomor Seri</th>
                <th>Kapasitas</th>
                <th>Status</th>
                <th>Jadwal Rawat</th>
                @if (auth()->user()->role == 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($armada as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->jenis_armada }}</td>
                    <td>{{ $item->nomor_seri }}</td>
                    <td>{{ $item->kapasitas }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ date('d-m-Y', strtotime($item->jadwal_rawat)) }}</td>
                    @if (auth()->user()->role == 'admin')
                        <td>
                            <a href="{{ route('armada.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('armada.destroy', $item->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
