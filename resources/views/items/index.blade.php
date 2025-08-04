@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Inventaris</h5>
                <a href="{{ route('items.create') }}" class="btn btn-light">
                    <i class="fas fa-plus"></i> Tambah Baru
                </a>
            </div>
        </div>

        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Barang</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Qty</th>
                            <th>Terakhir Update</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->name }}</td>
                                <td>
                                    <span
                                        class="badge
                                {{ $item->location->type === 'lab' ? 'bg-primary' : 'bg-success' }}">
                                        {{ $item->location->name }}
                                    </span>
                                </td>
                                <td><span class="badge bg-secondary">{{ $item->category->name }}</span></td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ $item->updated_at->diffForHumans() }}</td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'baru' => 'success',
                                            'dipakai' => 'primary',
                                            'diperbaiki' => 'warning',
                                            'rusak' => 'danger',
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$item->status] }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('items.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Hapus item ini?')">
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

            <div class="d-flex justify-content-center">
                {{ $items->links() }}
            </div>
        </div>
    </div>
@endsection
