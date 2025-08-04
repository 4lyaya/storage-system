@extends('layouts.super_admin')
@section('title', 'Dashboard')

@php
    $statusColors = [
        'baru' => ['color' => 'success', 'icon' => 'fa-star'],
        'dipakai' => ['color' => 'primary', 'icon' => 'fa-check-circle'],
        'diperbaiki' => ['color' => 'warning', 'icon' => 'fa-tools'],
        'rusak' => ['color' => 'danger', 'icon' => 'fa-exclamation-triangle'],
    ];
@endphp

@section('content')
    <div class="container-fluid  px-4 pb-5">
        <!-- Header Section -->
        <div class="header-section mb-5">
            <h1 class="display-6 fw-bold text-primary mb-3">
                <i class="fas fa-boxes me-3"></i>Manajemen Inventaris Sekolah
            </h1>

            <!-- Filter Card -->
            <div class="card glass-filter-card p-4 rounded-4 shadow-sm">
                <form method="GET" action="{{ route('super-admin.dashboard') }}">
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-4">
                            <div class="form-floating">
                                <input type="text" name="search" class="form-control border-0 bg-light"
                                    placeholder="Cari barang..." value="{{ request('search') }}">
                                <label class="text-muted small">
                                    <i class="fas fa-search me-2"></i>Cari Barang
                                </label>
                            </div>
                        </div>

                        <div class="col-12 col-md-3">
                            <div class="form-floating">
                                <select name="status" class="form-select border-0 bg-light">
                                    <option value="">Semua Status</option>
                                    @foreach ($statusColors as $status => $data)
                                        <option value="{{ $status }}"
                                            {{ request('status') == $status ? 'selected' : '' }}>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>
                                <label class="text-muted small">
                                    <i class="fas fa-filter me-2"></i>Status
                                </label>
                            </div>
                        </div>

                        <div class="col-12 col-md-3">
                            <div class="form-floating">
                                <select name="category" class="form-select border-0 bg-light">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <label class="text-muted small">
                                    <i class="fas fa-tag me-2"></i>Kategori
                                </label>
                            </div>
                        </div>

                        <div class="col-12 col-md-2">
                            <button type="submit" class="btn btn-primary w-100 h-100 py-3">
                                <i class="fas fa-sliders me-2"></i>Terapkan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Statistics Section -->
        <div class="row g-4 mb-5">
            <div class="col-12 col-md-6 col-lg-3">
                <div class="stat-card bg-gradient-primary text-white p-4 rounded-4 shadow-hover">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-white-20 p-3 rounded-3">
                            <i class="fas fa-flask fa-2x"></i>
                        </div>
                        <div>
                            <h6 class="text-white-80 mb-1">Total Lab</h6>
                            <h2 class="text-white mb-0 fw-bold">{{ $labs->count() }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <div class="stat-card bg-gradient-success text-white p-4 rounded-4 shadow-hover">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-white-20 p-3 rounded-3">
                            <i class="fas fa-chalkboard fa-2x"></i>
                        </div>
                        <div>
                            <h6 class="text-white-80 mb-1">Total Kelas</h6>
                            <h2 class="text-white mb-0 fw-bold">{{ $classrooms->count() }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <div class="stat-card bg-gradient-info text-white p-4 rounded-4 shadow-hover">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-white-20 p-3 rounded-3">
                            <i class="fas fa-microscope fa-2x"></i>
                        </div>
                        <div>
                            <h6 class="text-white-80 mb-1">Item di Lab</h6>
                            <h2 class="text-white mb-0 fw-bold">{{ $totalItems['labs'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <div class="stat-card bg-gradient-warning text-white p-4 rounded-4 shadow-hover">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-white-10 p-3 rounded-3">
                            <i class="fas fa-book-open fa-2x"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Item di Kelas</h6>
                            <h2 class="mb-0 fw-bold">{{ $totalItems['classrooms'] }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lab Section -->
        <div class="section-lab mb-5">
            <div class="section-header bg-primary-soft p-4 rounded-top-4 d-flex align-items-center">
                <h3 class="mb-0">
                    <i class="fas fa-flask me-3"></i>Laboratorium Komputer
                </h3>
                <span class="badge bg-primary rounded-pill fs-5 ms-3">
                    {{ $totalItems['labs'] }} Item
                </span>
            </div>

            <div class="row g-4">
                @forelse($labs as $lab)
                    <div class="col-12 col-lg-6">
                        <div class="lab-card card border-0 shadow-hover h-100">
                            <div class="card-header bg-primary-soft d-flex justify-content-between align-items-center p-4">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="fas fa-building fa-lg text-primary"></i>
                                    <h5 class="mb-0">{{ $lab->name }}</h5>
                                </div>
                                <span class="badge bg-primary rounded-pill">
                                    {{ $lab->items->count() }} Item
                                </span>
                            </div>

                            <div class="card-body p-4">
                                @if ($lab->items->isNotEmpty())
                                    <div class="row g-3">
                                        @foreach ($lab->items->groupBy('category.name') as $category => $items)
                                            <div class="col-12">
                                                <div class="category-header bg-light p-3 rounded-3 mb-3">
                                                    <h6 class="mb-0 text-primary">
                                                        <i class="fas fa-tag me-2"></i>{{ $category }}
                                                    </h6>
                                                </div>
                                                <div class="row g-3">
                                                    @foreach ($items as $item)
                                                        <div class="col-12 col-md-6">
                                                            <div class="item-card card border-0 shadow-sm hover-lift">
                                                                <div class="card-body p-3">
                                                                    <div
                                                                        class="d-flex justify-content-between align-items-start mb-3">
                                                                        <h6 class="card-title mb-0">
                                                                            <i
                                                                                class="fas fa-cube me-2"></i>{{ $item->name }}
                                                                        </h6>
                                                                        <span
                                                                            class="badge bg-{{ $statusColors[$item->status]['color'] }}-soft text-{{ $statusColors[$item->status]['color'] }}">
                                                                            <i
                                                                                class="fas {{ $statusColors[$item->status]['icon'] }} me-2"></i>
                                                                            {{ ucfirst($item->status) }}
                                                                        </span>
                                                                    </div>
                                                                    <div class="item-meta text-muted small">
                                                                        <div class="d-flex justify-content-between">
                                                                            <span>
                                                                                <i class="fas fa-hashtag me-2"></i>
                                                                                {{ $item->quantity }}
                                                                            </span>
                                                                            <span>
                                                                                <i class="fas fa-clock me-2"></i>
                                                                                {{ $item->updated_at->diffForHumans() }}
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="mt-3">
                                                                        <a href="{{ route('super-admin.items.show', $item->id) }}"
                                                                            class="btn btn-primary btn-sm">
                                                                            <i class="fas fa-info-circle me-1"></i>Detail
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="empty-state text-center py-5">
                                        <i class="fas fa-box-open fa-2x text-muted mb-3"></i>
                                        <p class="text-muted mb-0">Tidak ada item di lab ini</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state text-center py-5">
                            <i class="fas fa-flask fa-2x text-muted mb-3"></i>
                            <p class="text-muted mb-0">Belum ada lab terdaftar</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Classroom Section -->
        <div class="section-classroom mb-5">
            <div class="section-header bg-success-soft p-4 rounded-top-4 d-flex align-items-center">
                <h3 class="mb-0">
                    <i class="fas fa-chalkboard me-3"></i>Ruang Kelas
                </h3>
                <span class="badge bg-success rounded-pill fs-5 ms-3">
                    {{ $totalItems['classrooms'] }} Item
                </span>
            </div>

            <div class="row g-4">
                @forelse($classrooms as $classroom)
                    <div class="col-12 col-lg-6">
                        <div class="classroom-card card border-0 shadow-hover h-100">
                            <div class="card-header bg-success-soft d-flex justify-content-between align-items-center p-4">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="fas fa-school fa-lg text-success"></i>
                                    <h5 class="mb-0">{{ $classroom->name }}</h5>
                                </div>
                                <span class="badge bg-success rounded-pill">
                                    {{ $classroom->items->count() }} Item
                                </span>
                            </div>

                            <div class="card-body p-4">
                                @if ($classroom->items->isNotEmpty())
                                    <div class="row g-3">
                                        @foreach ($classroom->items->groupBy('category.name') as $category => $items)
                                            <div class="col-12">
                                                <div class="category-header bg-light p-3 rounded-3 mb-3">
                                                    <h6 class="mb-0 text-success">
                                                        <i class="fas fa-tag me-2"></i>{{ $category }}
                                                    </h6>
                                                </div>
                                                <div class="row g-3">
                                                    @foreach ($items as $item)
                                                        <div class="col-12 col-md-6">
                                                            <div class="item-card card border-0 shadow-sm hover-lift">
                                                                <div class="card-body p-3">
                                                                    <div
                                                                        class="d-flex justify-content-between align-items-start mb-3">
                                                                        <h6 class="card-title mb-0">
                                                                            <i
                                                                                class="fas fa-cube me-2"></i>{{ $item->name }}
                                                                        </h6>
                                                                        <span
                                                                            class="badge bg-{{ $statusColors[$item->status]['color'] }}-soft text-{{ $statusColors[$item->status]['color'] }}">
                                                                            <i
                                                                                class="fas {{ $statusColors[$item->status]['icon'] }} me-2"></i>
                                                                            {{ ucfirst($item->status) }}
                                                                        </span>
                                                                    </div>
                                                                    <div class="item-meta text-muted small">
                                                                        <div class="d-flex justify-content-between">
                                                                            <span>
                                                                                <i class="fas fa-hashtag me-2"></i>
                                                                                {{ $item->quantity }}
                                                                            </span>
                                                                            <span>
                                                                                <i class="fas fa-clock me-2"></i>
                                                                                {{ $item->updated_at->diffForHumans() }}
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="mt-3">
                                                                        <a href="{{ route('super-admin.items.show', $item->id) }}"
                                                                            class="btn btn-primary btn-sm">
                                                                            <i class="fas fa-info-circle me-1"></i>Detail
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="empty-state text-center py-5">
                                        <i class="fas fa-box-open fa-2x text-muted mb-3"></i>
                                        <p class="text-muted mb-0">Tidak ada item di kelas ini</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state text-center py-5">
                            <i class="fas fa-chalkboard fa-2x text-muted mb-3"></i>
                            <p class="text-muted mb-0">Belum ada kelas terdaftar</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    <!-- Footer -->
    {{-- <footer class="footer mt-auto py-4 bg-light border-top">
        <div class="container-fluid px-4">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <span class="text-muted">
                        © {{ date('Y') }} SmartTrack Inventory. All rights reserved.<br>
                        Created by <strong class="text-primary">Akmal Raditya Wijaya</strong>
                    </span>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="d-flex flex-column flex-md-row justify-content-md-end gap-2">
                        <a href="#" class="text-decoration-none text-primary hover-primary">
                            <i class="fas fa-lock me-1"></i>Privacy Policy
                        </a>
                        <a href="#" class="text-decoration-none text-primary hover-primary">
                            <i class="fas fa-file-contract me-1"></i>Terms of Service
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer> --}}
@endsection

@push('styles')
    <style>
        .glass-filter-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .stat-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, #3B82F6 0%, #6366F1 100%);
        }

        .bg-gradient-success {
            background: linear-gradient(135deg, #16B85D 0%, #4CAF50 100%);
        }

        .bg-gradient-info {
            background: linear-gradient(135deg, #3B82F6 0%, #3B82F6 100%);
        }

        .bg-gradient-warning {
            background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%);
        }

        .shadow-hover {
            transition: box-shadow 0.3s ease;
        }

        .shadow-hover:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .bg-primary-soft {
            background-color: rgba(59, 130, 246, 0.1);
        }

        .bg-success-soft {
            background-color: rgba(16, 185, 129, 0.1);
        }

        .item-card {
            transition: transform 0.2s ease;
        }

        .item-card:hover {
            transform: translateY(-2px);
        }

        .empty-state {
            opacity: 0.7;
            transition: opacity 0.3s ease;
        }

        .empty-state:hover {
            opacity: 1;
        }

        .category-header {
            background: linear-gradient(15deg, #f8f9fa, #e9ecef);
            border-left: 4px solid #3B82F6;
        }

        .hover-lift {
            transition: transform 0.2s ease;
        }

        .hover-lift:hover {
            transform: translateY(-3px);
        }

        /* Footer Styles */
        /* .footer {
            background-color: #f8f9fa;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            margin-top: auto;
            box-shadow: 0 -2px 15px rgba(0, 0, 0, 0.03);
        }

        .hover-primary {
            transition: all 0.3s ease;
            position: relative;
        }

        .hover-primary::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 0;
            background-color: #3B82F6;
            transition: width 0.3s ease;
        }

        .hover-primary:hover {
            color: #2563eb !important;
        }

        .hover-primary:hover::after {
            width: 100%;
        } */
    </style>
@endpush
