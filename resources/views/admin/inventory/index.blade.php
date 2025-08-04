@extends('layouts.admin')
@section('title', 'Dashboard')

@php
    $statusColors = [
        'baru' => ['color' => 'success', 'icon' => ''],
        'dipakai' => ['color' => 'primary', 'icon' => ''],
        'diperbaiki' => ['color' => 'warning', 'icon' => ''],
        'rusak' => ['color' => 'danger', 'icon' => ''],
    ];
@endphp

@section('content')
    <div class="container-fluid">
        <!-- Statistics Header -->
        <div class="row mb-4">
            <div class="col-md-12">
                <h1 class="display-5 fw-bold text-primary">
                    Manajemen Inventaris Sekolah
                </h1>
                <div class="row g-3 mt-2">
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="stat-card bg-primary text-white p-3 rounded-3 shadow">
                            <h5 class="stat-title">Total Lab</h5>
                            <div class="stat-content fs-4">{{ $labs->count() }}</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="stat-card bg-success text-white p-3 rounded-3 shadow">
                            <h5 class="stat-title">Total Kelas</h5>
                            <div class="stat-content fs-4">{{ $classrooms->count() }}</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="stat-card bg-info text-white p-3 rounded-3 shadow">
                            <h5 class="stat-title">Item di Lab</h5>
                            <div class="stat-content fs-4">{{ $totalItems['labs'] }}</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="stat-card bg-warning text-dark p-3 rounded-3 shadow">
                            <h5 class="stat-title">Item di Kelas</h5>
                            <div class="stat-content fs-4">{{ $totalItems['classrooms'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lab Section -->
        <div class="row mb-5">
            <div class="col-md-12">
                <h2 class="section-header mb-4 text-primary">
                    Lab Komputer
                    <span class="badge bg-primary rounded-pill fs-6">{{ $totalItems['labs'] }}</span>
                </h2>

                @forelse($labs as $lab)
                    <div class="room-card card border-0 shadow-sm mb-4">
                        <div
                            class="card-header bg-primary text-white d-flex justify-content-between align-items-center pe-3">
                            <button class="btn btn-link text-white text-decoration-none" data-bs-toggle="collapse"
                                data-bs-target="#lab-{{ $lab->id }}">
                                <h5 class="mb-0">
                                    {{ $lab->name }}
                                    <small class="fs-6">({{ $lab->items->count() }} item)</small>
                                </h5>
                            </button>
                            <span class="badge bg-white text-primary fs-6">{{ $lab->description }}</span>
                        </div>

                        <div id="lab-{{ $lab->id }}" class="collapse show">
                            <div class="card-body p-3">
                                @if ($lab->items->isNotEmpty())
                                    <div class="row g-3">
                                        @foreach ($lab->items->groupBy('category.name') as $category => $items)
                                            <div class="col-12">
                                                <div class="category-header bg-light p-2 rounded">
                                                    <h6 class="mb-0 text-muted">{{ $category }}</h6>
                                                </div>
                                                <div class="row g-3 mt-1">
                                                    @foreach ($items as $item)
                                                        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                                                            <div class="item-card card h-100 shadow-sm">
                                                                <div class="card-body">
                                                                    <div
                                                                        class="d-flex justify-content-between align-items-start mb-2">
                                                                        <h5 class=" card-title text-truncate">
                                                                            {{ $item->name }}</h5>
                                                                        <span
                                                                            class="badge bg-{{ $statusColors[$item->status]['color'] }}">
                                                                            {{ ucfirst($item->status) }}
                                                                        </span>
                                                                    </div>
                                                                    <div class="item-meta text-muted small">
                                                                        <div class="mb-1">
                                                                            Jumlah: {{ $item->quantity }}
                                                                        </div>
                                                                        <div class="text-truncate">
                                                                            Terakhir update:
                                                                            {{ $item->updated_at->diffForHumans() }}
                                                                        </div>
                                                                    </div>
                                                                    <a href="{{ route('admin.items.show', $item) }}"
                                                                        class="btn btn-primary mt-3">Lihat Detail</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="alert alert-warning mb-0">
                                        Tidak ada item di lab ini
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-danger">
                        Belum ada lab terdaftar
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Classroom Section -->
        <div class="row">
            <div class="col-md-12">
                <h2 class="section-header mb-4 text-success">
                    Ruang Kelas
                    <span class="badge bg-success rounded-pill fs-6">{{ $totalItems['classrooms'] }}</span>
                </h2>

                @forelse($classrooms as $classroom)
                    <div class="room-card card border-0 shadow-sm mb-4">
                        <div
                            class="card-header bg-success text-white d-flex justify-content-between align-items-center pe-3">
                            <button class="btn btn-link text-white text-decoration-none" data-bs-toggle="collapse"
                                data-bs-target="#class-{{ $classroom->id }}">
                                <h5 class="mb-0">
                                    {{ $classroom->name }}
                                    <small class="fs-6">({{ $classroom->items->count() }} item)</small>
                                </h5>
                            </button>
                            <span class="badge bg-white text-success fs-6">{{ $classroom->description }}</span>
                        </div>

                        <div id="class-{{ $classroom->id }}" class="collapse show">
                            <div class="card-body p-3">
                                @if ($classroom->items->isNotEmpty())
                                    <div class="row g-3">
                                        @foreach ($classroom->items->groupBy('category.name') as $category => $items)
                                            <div class="col-12">
                                                <div class="category-header bg-light p-2 rounded">
                                                    <h6 class="mb-0 text-muted">{{ $category }}</h6>
                                                </div>
                                                <div class="row g-3 mt-1">
                                                    @foreach ($items as $item)
                                                        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                                                            <div class="item-card card h-100 shadow-sm">
                                                                <div class="card-body">
                                                                    <div
                                                                        class="d-flex justify-content-between align-items-start mb-2">
                                                                        <h5 class="card-title text-truncate">
                                                                            {{ $item->name }}</h5>
                                                                        <span
                                                                            class="badge bg-{{ $statusColors[$item->status]['color'] }}">
                                                                            {{ ucfirst($item->status) }}
                                                                        </span>
                                                                    </div>
                                                                    <div class="item-meta text-muted small">
                                                                        <div class="mb-1">
                                                                            Jumlah: {{ $item->quantity }}
                                                                        </div>
                                                                        <div class="text-truncate">
                                                                            Terakhir update:
                                                                            {{ $item->updated_at->diffForHumans() }}
                                                                        </div>
                                                                    </div>
                                                                    <a href="{{ route('admin.items.show', $item) }}"
                                                                        class="btn btn-primary mt-3">Lihat Detail</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="alert alert-warning mb-0">
                                        Tidak ada item di kelas ini
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-danger">
                        Belum ada kelas terdaftar
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .stat-card {
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .section-header {
            padding-bottom: 0.5rem;
            border-bottom: 3px solid;
        }

        .room-card .card-header {
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .room-card .card-header:hover {
            filter: brightness(95%);
        }

        .item-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .item-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .category-header {
            background: linear-gradient(15deg, #f8f9fa, #e9ecef);
        }

        .badge {
            font-weight: 500;
            padding: 0.5em 0.8em;
        }
    </style>
@endpush
