@extends('layouts.super_admin')
@section('title', 'Daftar Barang')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <!-- Card Header -->
            <div class="card-header bg-gradient-primary text-white d-flex align-items-center justify-content-between py-3">
                <div class="d-flex align-items-center">
                    <i class="fas fa-boxes fs-3 me-3"></i>
                    <h4 class="m-0 fw-bold">Manajemen Inventaris</h4>
                </div>
                <a href="{{ route('super-admin.items.create') }}" class="btn btn-light btn-sm shadow-sm">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Baru
                </a>
            </div>

            <!-- Card Body -->
            <div class="card-body">
                <!-- Alert -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeIn"
                        role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Filter Section -->
                <form method="GET" action="{{ route('super-admin.items.index') }}" class="mb-4">
                    <div class="row g-3 align-items-end">
                        <!-- Search Input -->
                        <div class="col-md-4">
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-start-0"
                                    placeholder="Cari barang..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <!-- Location Filter -->
                        <div class="col-md-2">
                            <select name="location" class="form-select shadow-sm">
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
                        <div class="col-md-2">
                            <select name="category" class="form-select shadow-sm">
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
                        <div class="col-md-2">
                            <select name="status" class="form-select shadow-sm">
                                <option value="">Semua Status</option>
                                @foreach (['baru' => 'Baru', 'dipakai' => 'Dipakai', 'diperbaiki' => 'Diperbaiki', 'rusak' => 'Rusak'] as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ request('status') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Action Buttons -->

                        <div class="col-md-2">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary shadow-sm">
                                    <i class="fas fa-filter me-4"></i>Filter
                                </button>
                                <a href="{{ route('super-admin.items.index') }}"
                                    class="btn btn-outline-secondary shadow-sm">
                                    <i class="fas fa-sync-alt me-4"></i>Reset
                                </a>
                            </div>
                        </div>


                    </div>
                </form>

                <!-- Table Section -->
                <div class="table-responsive rounded-3 shadow-sm">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-gradient-primary text-white">
                            <tr>
                                <th class="ps-4" style="width: 50px;">#</th>
                                <th>Nama Barang</th>
                                <th style="min-width: 180px;">Dibuat Pada</th>
                                <th style="min-width: 180px;">Diupdate Pada</th>
                                <th style="min-width: 120px;">Lokasi</th>
                                <th style="min-width: 120px;">Kategori</th>
                                <th style="min-width: 100px;">Qty</th>
                                <th style="min-width: 130px;">Status</th>
                                <th class="text-end pe-4" style="min-width: 150px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($items as $item)
                                <tr class="align-middle">
                                    <td class="ps-4 fw-bold text-muted">
                                        {{ ($items->currentPage() - 1) * $items->perPage() + $loop->iteration }}
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="icon-wrapper bg-light-primary rounded-2 p-2 me-3">
                                                <i class="fas fa-box text-primary fs-5"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-primary mb-1">{{ $item->name }}</div>
                                                <small class="text-muted text-truncate d-block" style="max-width: 300px;">
                                                    {{ $item->description }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-muted small">
                                            <i class="fas fa-calendar-plus me-2"></i>
                                            {{ $item->created_at->translatedFormat('d M Y') }}
                                            <div class="text-muted">
                                                <i class="fas fa-clock me-2"></i>
                                                {{ $item->created_at->format('H:i') }} WIB
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-muted small">
                                            <i class="fas fa-sync-alt me-2"></i>
                                            {{ $item->updated_at->translatedFormat('d M Y') }}
                                            <div class="text-muted">
                                                <i class="fas fa-clock me-2"></i>
                                                {{ $item->updated_at->format('H:i') }} WIB
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span
                                            class="badge {{ $item->location->type === 'lab' ? 'bg-primary' : 'bg-success' }} rounded-pill py-2 px-3">
                                            <i
                                                class="fas {{ $item->location->type === 'lab' ? 'fa-flask' : 'fa-building' }} me-2"></i>
                                            {{ $item->location->name }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge bg-secondary rounded-pill py-2 px-3">
                                            <i class="fas fa-tag me-2"></i>
                                            {{ $item->category->name }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge bg-primary rounded-pill py-2 px-3">
                                            <i class="fas fa-cubes me-2"></i>
                                            {{ $item->quantity }}
                                        </span>
                                    </td>

                                    <td>
                                        @php
                                            $statusStyles = [
                                                'baru' => ['color' => 'success', 'icon' => 'fa-star'],
                                                'dipakai' => ['color' => 'primary', 'icon' => 'fa-check-circle'],
                                                'diperbaiki' => ['color' => 'warning', 'icon' => 'fa-tools'],
                                                'rusak' => ['color' => 'danger', 'icon' => 'fa-exclamation-triangle'],
                                            ][$item->status];
                                        @endphp
                                        <span
                                            class="badge bg-{{ $statusStyles['color'] }}-subtle text-{{ $statusStyles['color'] }} rounded-pill py-2 px-3">
                                            <i class="fas {{ $statusStyles['icon'] }} me-2"></i>
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>

                                    <td class="text-end pe-4">
                                        <div class="d-flex gap-2 justify-content-end">
                                            <a href="{{ route('super-admin.items.edit', $item->id) }}"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                                data-bs-toggle="tooltip" title="Edit">
                                                <i class="fas fa-edit me-1"></i>Edit
                                            </a>

                                            <form action="{{ route('super-admin.items.destroy', $item->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus item ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                                    data-bs-toggle="tooltip" title="Hapus">
                                                    <i class="fas fa-trash-alt me-1"></i>Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="empty-state">
                                            <img src="{{ asset('assets/img/empty-item.svg') }}" alt="Empty"
                                                class="img-fluid mb-3" style="max-width: 200px;">
                                            <h5 class="text-muted mb-2">Belum ada barang yang tersedia</h5>
                                            <p class="text-muted">Mulai dengan menambahkan barang baru</p>
                                            <a href="{{ route('super-admin.items.create') }}"
                                                class="btn btn-primary mt-2">
                                                <i class="fas fa-plus me-2"></i>Tambah Barang
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($items->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                        <div class="text-muted small">
                            Menampilkan {{ $items->firstItem() }} - {{ $items->lastItem() }} dari {{ $items->total() }}
                            item
                        </div>
                        <div>
                            {{ $items->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .card-header.bg-gradient-primary {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        }

        .table thead {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        }

        .table-hover tbody tr:hover {
            background: rgba(0, 0, 0, 0.05);
        }

        .icon-wrapper {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-state img {
            max-width: 150px;
        }

        .badge {
            font-size: 0.9rem;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Inisialisasi tooltip
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            const tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
@endpush
