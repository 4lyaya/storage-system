@extends('layouts.super_admin')
@section('title', 'Daftar Ruangan')

@section('content')
    <div class="container-fluid">
        <div class="card shadow-lg">
            <!-- Card Header -->
            <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between py-3">
                <div class="d-flex align-items-center">
                    <i class="fas fa-map-marker-alt fs-3 me-3"></i>
                    <h4 class="m-0 fw-bold">Manajemen Ruangan</h4>
                </div>
                <a href="{{ route('super-admin.locations.create') }}" class="btn btn-light btn-sm shadow-sm"
                    data-bs-toggle="tooltip" title="Tambah Ruangan Baru">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Baru
                </a>
            </div>

            <!-- Card Body -->
            <div class="card-body">
                <!-- Alert Messages -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeIn mb-4"
                        role="alert" data-auto-dismiss="3000">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show animate__animated animate__headShake mb-4"
                        role="alert" data-auto-dismiss="5000">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Filter Section -->
                <form method="GET" action="{{ route('super-admin.locations.index') }}" class="mb-4">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-8">
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-start-0"
                                    placeholder="Cari ruangan..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary shadow-sm flex-grow-1">
                                    <i class="fas fa-filter me-2"></i>Filter
                                </button>
                                <a href="{{ route('super-admin.locations.index') }}"
                                    class="btn btn-outline-secondary shadow-sm">
                                    <i class="fas fa-sync-alt me-2"></i>Reset
                                </a>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Stats Cards -->
                <div class="row mb-4 g-3">
                    <div class="col-md-6">
                        <div class="card border-primary shadow-sm">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="icon-wrapper bg-primary text-white rounded-circle p-2">
                                        <i class="fas fa-laptop-house fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="card-title text-muted mb-0">Lab Komputer</h6>
                                        <h3 class="text-primary mb-0">{{ $labCount }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-success shadow-sm">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="icon-wrapper bg-success text-white rounded-circle p-2">
                                        <i class="fas fa-chalkboard-teacher fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="card-title text-muted mb-0">Ruang Kelas</h6>
                                        <h3 class="text-success mb-0">{{ $classroomCount }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table Section -->
                <div class="table-responsive rounded-3 shadow-sm">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th class="ps-4" style="min-width: 50px;">#</th>
                                <th>Nama Ruangan</th>
                                <th style="min-width: 120px;">Tipe</th>
                                <th style="min-width: 120px;">Jumlah Item</th>
                                <th class="text-end pe-4" style="min-width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($locations as $location)
                                <tr class="animate__animated animate__fadeIn">
                                    <td class="ps-4 fw-bold text-muted">
                                        {{ ($locations->currentPage() - 1) * $locations->perPage() + $loop->iteration }}
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="icon-wrapper bg-light-primary rounded-circle p-2 me-3">
                                                <i class="fas fa-map-marker-alt text-primary fs-5"></i>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <div class="fw-bold text-primary mb-1">{{ $location->name }}</div>
                                                @if ($location->description)
                                                    <small class="text-muted text-truncate" style="max-width: 300px;">
                                                        {{ $location->description }}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span
                                            class="badge rounded-pill py-2 px-3
                                            {{ $location->type === 'lab' ? 'bg-primary' : 'bg-success' }}">
                                            <i
                                                class="fas {{ $location->type === 'lab' ? 'fa-flask' : 'fa-chalkboard' }} me-2"></i>
                                            {{ $location->type === 'lab' ? 'Lab' : 'Kelas' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge bg-primary rounded-pill py-2 px-3">
                                            <i class="fas fa-cubes me-2"></i>
                                            {{ $location->items_count }}
                                        </span>
                                    </td>

                                    <td class="text-end pe-4">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('super-admin.locations.edit', $location->id) }}"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                                data-bs-toggle="tooltip" title="Edit Ruangan">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>

                                            <form action="{{ route('super-admin.locations.destroy', $location->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus ruangan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                                    title="Hapus Ruangan">
                                                    <i class="fas fa-trash-alt me-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="empty-state">
                                            <img src="{{ asset('assets/img/empty-location.svg') }}" alt="Empty"
                                                class="img-fluid mb-3" style="max-width: 200px;"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/img/empty-state.svg') }}'">
                                            <h5 class="text-muted mb-2">Belum ada ruangan</h5>
                                            <p class="text-muted">Mulai dengan menambahkan ruangan baru</p>
                                            <a href="{{ route('super-admin.locations.create') }}"
                                                class="btn btn-primary mt-2">
                                                <i class="fas fa-plus me-2"></i>Tambah Ruangan
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($locations->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                        <div class="text-muted small">
                            Menampilkan {{ $locations->firstItem() }} - {{ $locations->lastItem() }} dari
                            {{ $locations->total() }} ruangan
                        </div>
                        <div>
                            {{ $locations->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .card-header {
            border-radius: 0.5rem 0.5rem 0 0;
        }

        .table thead {
            background-color: var(--bs-primary);
        }

        .table-hover tbody tr {
            transition: all 0.2s ease;
        }

        .table-hover tbody tr:hover {
            transform: translateX(5px);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }

        .icon-wrapper {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .badge {
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .empty-state img {
            max-width: 200px;
            opacity: 0.8;
        }

        .btn-outline-primary {
            border-width: 2px;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background-color: var(--bs-primary);
            color: white !important;
        }

        @media (max-width: 768px) {
            .card-header {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 1rem;
            }

            .d-inline-flex.gap-2 {
                flex-direction: column;
                width: 100%;
            }

            .btn {
                width: 100%;
            }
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

        // Auto-dismiss alerts
        document.querySelectorAll('.alert').forEach(alert => {
            const autoDismissTime = alert.getAttribute('data-auto-dismiss');
            if (autoDismissTime) {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, autoDismissTime);
            }
        });
    </script>
@endpush
