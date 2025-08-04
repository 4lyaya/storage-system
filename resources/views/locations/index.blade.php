@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Ruangan</h5>
                <a href="{{ route('locations.create') }}" class="btn btn-light">
                    <i class="fas fa-plus"></i> Tambah Baru
                </a>
            </div>
        </div>

        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card border-primary">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-laptop-house text-primary"></i> Lab Komputer
                            </h5>
                            <h3 class="text-primary">{{ $labCount }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-success">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-chalkboard-teacher text-success"></i> Ruang Kelas
                            </h5>
                            <h3 class="text-success">{{ $classroomCount }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Lokasi</th>
                            <th>Tipe</th>
                            {{-- <th>Deskripsi</th> --}}
                            <th>Jumlah Item</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($locations as $location)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $location->name }}</td>
                                <td>
                                    <span
                                        class="badge
                                {{ $location->type === 'lab' ? 'bg-primary' : 'bg-success' }}">
                                        {{ $location->type === 'lab' ? 'Lab' : 'Kelas' }}
                                    </span>
                                </td>
                                {{-- <td>{{ Str::limit($location->description, 50) }}</td> --}}
                                <td>{{ $location->items_count }}</td>
                                <td>
                                    <a href="{{ route('locations.edit', $location->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('locations.destroy', $location->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Hapus Ruangan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $locations->links() }}
            </div>
        </div>
    </div>
@endsection
