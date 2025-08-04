@extends('layouts.super_admin')

@section('title', 'Daftar Kategori')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between py-3">
                <div class="d-flex align-items-center">
                    <i class="fas fa-tags fs-4 me-3"></i>
                    <h5 class="m-0 fw-bold">Manajemen Kategori</h5>
                </div>
                <a href="{{ route('super-admin.categories.create') }}" class="btn btn-light btn-sm shadow-sm"
                    data-bs-toggle="tooltip" title="Tambah Kategori Baru">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Kategori
                </a>
            </div>

            <div class="card-body">
                <!-- Alert Messages -->
                <div class="alert-container">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeIn"
                            role="alert" data-auto-dismiss="3000">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show animate__animated animate__headShake"
                            role="alert" data-auto-dismiss="5000">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                </div>

                <!-- Search and Filter Section -->
                <form method="GET" action="{{ route('super-admin.categories.index') }}" id="filterForm">
                    <div class="row mb-4 g-3 align-items-end">
                        <div class="col-md-6">
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-start-0"
                                    placeholder="Cari kategori..." value="{{ request('search') }}" id="searchInput">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <select name="sort" class="form-select shadow-sm" id="sortSelect"
                                onchange="this.form.submit()">
                                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>
                                    Nama (A-Z)
                                </option>
                                <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>
                                    Nama (Z-A)
                                </option>
                                <option value="items_asc" {{ request('sort') == 'items_asc' ? 'selected' : '' }}>
                                    Jumlah Item (Sedikit)
                                </option>
                                <option value="items_desc" {{ request('sort') == 'items_desc' ? 'selected' : '' }}>
                                    Jumlah Item (Banyak)
                                </option>
                            </select>
                        </div>
                    </div>
                </form>

                <!-- Table Section -->
                <div class="table-container border rounded-3 overflow-hidden shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th class="ps-4" style="min-width: 60px;">#</th>
                                    <th>Nama Kategori</th>
                                    <th style="min-width: 250px;">Distribusi Item</th>
                                    <th class="text-end pe-4" style="min-width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="categoryTable">
                                @forelse ($categories as $category)
                                    <tr class="animate__animated animate__fadeIn">
                                        <td class="ps-4 fw-bold text-muted align-middle">
                                            {{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}
                                        </td>

                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-wrapper bg-light-primary rounded-circle p-2 me-3">
                                                    <i class="fas fa-tag text-primary fs-5"></i>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <div class="fw-bold text-primary mb-1">{{ $category->name }}</div>
                                                    <small class="text-muted">
                                                        Dibuat: {{ $category->created_at->isoFormat('DD MMM YYYY') }}
                                                    </small>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="align-middle">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="progress flex-grow-1" style="height: 20px;">
                                                    @php
                                                        $maxItems = $maxItems > 0 ? $maxItems : 1;
                                                        $percentage = ($category->items_count / $maxItems) * 100;
                                                    @endphp
                                                    <div class="progress-bar bg-primary" role="progressbar"
                                                        style="width: {{ $percentage }}%"
                                                        aria-valuenow="{{ $category->items_count }}" aria-valuemin="0"
                                                        aria-valuemax="{{ $maxItems }}">
                                                        <span class="progress-text">{{ round($percentage) }}%</span>
                                                    </div>
                                                </div>
                                                <span class="badge bg-primary rounded-pill py-2 px-3">
                                                    <i class="fas fa-cubes me-2"></i>
                                                    {{ $category->items_count }}
                                                </span>
                                            </div>
                                        </td>

                                        <td class="text-end pe-4 align-middle">
                                            <div class="d-inline-flex gap-2">
                                                <a href="{{ route('super-admin.categories.edit', $category->id) }}"
                                                    class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                                    data-bs-toggle="tooltip" title="Edit Kategori">
                                                    <i class="fas fa-edit me-1"></i> Edit
                                                </a>

                                                <form action="{{ route('super-admin.categories.destroy', $category->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                                        title="Hapus Kategori">
                                                        <i class="fas fa-trash-alt me-1"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5">
                                            <div class="empty-state animate__animated animate__fadeIn">
                                                <img src="{{ asset('assets/img/empty-category.svg') }}" alt="Empty"
                                                    class="img-fluid mb-3" style="max-width: 200px;"
                                                    onerror="this.onerror=null;this.src='{{ asset('assets/img/empty-state.svg') }}'">
                                                <h5 class="text-muted mb-2">Belum ada kategori</h5>
                                                <p class="text-muted">Mulai dengan membuat kategori baru</p>
                                                <a href="{{ route('super-admin.categories.create') }}"
                                                    class="btn btn-primary mt-2">
                                                    <i class="fas fa-plus me-2"></i>Tambah Kategori
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($categories->hasPages())
                        <div class="d-flex justify-content-between align-items-center px-4 py-3 border-top">
                            <div class="text-muted small">
                                Menampilkan {{ $categories->firstItem() }} - {{ $categories->lastItem() }} dari
                                {{ $categories->total() }} kategori
                            </div>
                            <div>
                                {{ $categories->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        .table-container {
            background: #fff;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
        }

        .icon-wrapper {
            width: 40px;    
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            border-radius: 50%;
            transition: transform 0.2s ease;
        }

        .table-hover tbody tr {
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .table-hover tbody tr:hover {
            transform: translateX(5px);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }

        .progress-bar {
            transition: width 0.5s ease-in-out;
            position: relative;
        }

        .progress-text {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            color: white;
            font-weight: bold;
        }

        .empty-state {
            opacity: 0;
            animation: fadeIn 0.5s ease-in forwards;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        .btn-outline-primary {
            border-width: 2px;
            transition: all 0.2s ease;
        }

        .btn-outline-primary:hover {
            background-color: var(--bs-primary);
            color: white !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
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

        // Live Search
        const searchInput = document.getElementById('searchInput');
        const filterForm = document.getElementById('filterForm');

        searchInput.addEventListener('input', function() {
            filterForm.submit();
        });
    </script>
@endpush
