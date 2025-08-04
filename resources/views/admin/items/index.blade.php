@extends('layouts.admin')
@section('title', 'Daftar Barang')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between py-3">
                <h5 class="m-0 fw-bold">
                    <i class="fas fa-boxes me-2"></i>Manajemen Inventaris
                </h5>
                <a href="{{ route('admin.items.create') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Baru
                </a>
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Filter Section -->
                <div class="filter-card mb-4 border rounded-3 p-4 bg-light">
                    <form method="GET" action="{{ route('admin.items.index') }}">
                        <div class="row g-3 align-items-end">
                            <!-- Search Input -->
                            <div class="col-12 col-md-3">
                                <label class="form-label small text-muted mb-1">Cari Barang</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Nama barang/lokasi/kategori..." value="{{ request('search') }}">
                                </div>
                            </div>

                            <!-- Location Filter -->
                            <div class="col-6 col-md-2">
                                <label class="form-label small text-muted mb-1">Lokasi</label>
                                <select name="location" class="form-select">
                                    <option value="">Semua Lokasi</option>
                                    @foreach ($locations as $location)
                                        <option value="{{ $location->id }}"
                                            {{ request('location') == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Category Filter -->
                            <div class="col-6 col-md-2">
                                <label class="form-label small text-muted mb-1">Kategori</label>
                                <select name="category" class="form-select">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Status Filter -->
                            <div class="col-6 col-md-2">
                                <label class="form-label small text-muted mb-1">Status</label>
                                <select name="status" class="form-select">
                                    <option value="">Semua Status</option>
                                    @foreach (['baru' => 'success', 'dipakai' => 'primary', 'diperbaiki' => 'warning', 'rusak' => 'danger'] as $status => $color)
                                        <option value="{{ $status }}"
                                            {{ request('status') == $status ? 'selected' : '' }}>
                                            <i class="fas fa-circle text-{{ $color }} me-1"></i>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Action Buttons -->
                            <div class="col-6 col-md-3">
                                <div class="d-grid gap-2 d-md-block">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter me-2"></i>Terapkan
                                    </button>
                                    <a href="{{ route('admin.items.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-undo me-2"></i>Reset
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Table Section -->
                <div class="table-container border rounded-3 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th class="ps-4">#</th>
                                    <th>Nama Barang</th>
                                    <th>Tanggal</th>
                                    <th>Lokasi</th>
                                    <th>Kategori</th>
                                    <th>Qty</th>
                                    <th>Update Terakhir</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr class="align-middle">
                                        <td class="ps-4 fw-bold text-muted">
                                            {{ ($items->currentPage() - 1) * $items->perPage() + $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="icon-wrapper bg-light-primary rounded-circle p-2 me-3">
                                                    <i class="fas fa-box text-primary"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold">{{ $item->name }}</div>
                                                    <small
                                                        class="text-muted">{{ Str::limit($item->description, 40) }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar-plus me-2"></i>
                                                    {{ $item->created_at->setTimezone('Asia/Jakarta')->translatedFormat('d M Y') }}
                                                </small>
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-2"></i>
                                                    {{ $item->created_at->setTimezone('Asia/Jakarta')->format('H:i') }} WIB
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="badge {{ $item->location->type === 'lab' ? 'bg-primary' : 'bg-success' }} rounded-pill">
                                                <i
                                                    class="fas {{ $item->location->type === 'lab' ? 'fa-flask' : 'fa-chalkboard' }} me-2"></i>
                                                {{ $item->location->name }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary rounded-pill">
                                                <i class="fas fa-tag me-2"></i>
                                                {{ $item->category->name }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <i class="fas fa-cubes me-2"></i>
                                                {{ $item->quantity }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-2"></i>
                                                {{ $item->updated_at->diffForHumans() }}
                                            </small>
                                        </td>
                                        <td>
                                            @php
                                                $statusData = [
                                                    'baru' => ['color' => 'success', 'icon' => 'fa-star'],
                                                    'dipakai' => ['color' => 'primary', 'icon' => 'fa-check-circle'],
                                                    'diperbaiki' => ['color' => 'warning', 'icon' => 'fa-tools'],
                                                    'rusak' => [
                                                        'color' => 'danger',
                                                        'icon' => 'fa-exclamation-triangle',
                                                    ],
                                                ][$item->status];
                                            @endphp
                                            <span
                                                class="badge bg-{{ $statusData['color'] }}-subtle text-{{ $statusData['color'] }} rounded-pill">
                                                <i class="fas {{ $statusData['icon'] }} me-2"></i>
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-inline-flex">
                                                <a href="{{ route('admin.items.edit', $item->id) }}"
                                                    class="btn btn-sm btn-outline-warning rounded-circle me-2"
                                                    data-bs-toggle="tooltip" title="Edit">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                                {{-- <form action="{{ route('admin.items.destroy', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-sm btn-outline-danger rounded-circle"
                                                        data-bs-toggle="tooltip" title="Hapus"
                                                        onclick="return confirm('Hapus item ini?')">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form> --}}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center px-4 py-3 border-top">
                        <div class="text-muted small">
                            Menampilkan {{ $items->firstItem() }} - {{ $items->lastItem() }} dari {{ $items->total() }}
                            item
                        </div>
                        <div>
                            {{ $items->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .filter-card {
            background: rgba(13, 110, 253, 0.05);
            border: 1px solid rgba(13, 110, 253, 0.15) !important;
        }

        .icon-wrapper {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.04);
        }

        .badge.rounded-pill {
            padding: 0.5em 1em;
        }

        .btn-outline-warning {
            border-color: #ffc107;
            color: #ffc107;
        }

        .btn-outline-warning:hover {
            background-color: #ffc107;
            color: #000;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        })
    </script>
@endpush
