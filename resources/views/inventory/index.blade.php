@extends('layouts.app')
@php
    $statusColors = [
        'baru' => 'success',
        'dipakai' => 'primary',
        'diperbaiki' => 'warning',
        'rusak' => 'danger',
    ];
@endphp

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-md-12">
                <h1 class="display-4">Inventory Sekolah</h1>
                <div class="d-flex gap-3">
                    <div class="alert alert-info">
                        Total Lab: {{ $labs->count() }} |
                        Total Item di Lab: {{ $totalItems['labs'] }}
                    </div>
                    <div class="alert alert-warning">
                        Total Kelas: {{ $classrooms->count() }} |
                        Total Item di Kelas: {{ $totalItems['classrooms'] }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Lab Komputer -->
        <div class="row mb-5">
            <div class="col-md-12">
                <h2 class="mb-3 text-primary">
                    <i class="fas fa-desktop"></i> Lab Komputer
                    <span class="badge bg-primary rounded-pill">{{ $totalItems['labs'] }}</span>
                </h2>

                @forelse($labs as $lab)
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-primary text-white d-flex justify-content-between">
                            <h5 class="mb-0">
                                {{ $lab->name }}
                                <small>({{ $lab->items->count() }} item)</small>
                            </h5>
                            <div class="text-muted">{{ $lab->description }}</div>
                        </div>

                        <div class="card-body">
                            @if ($lab->items->isNotEmpty())
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>#</th>
                                                <th>Nama Barang</th>
                                                <th>Kategori</th>
                                                <th>Jumlah</th>
                                                {{-- <th>Deskripsi</th> --}}
                                                <th>Terakhir Diupdate</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($lab->items as $index => $item)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $item->name }}</td>
                                                    <td>
                                                        <span class="badge bg-secondary">
                                                            {{ $item->category->name }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $item->quantity }}</td>
                                                    {{-- <td>{{ Str::limit($item->description, 50) }}</td> --}}
                                                    <td>{{ $item->updated_at->diffForHumans() }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $statusColors[$item->status] }}">
                                                            {{ ucfirst($item->status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-warning">
                                    Tidak ada item di lab ini
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="alert alert-danger">
                        Belum ada lab terdaftar
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Section Kelas -->
        <div class="row">
            <div class="col-md-12">
                <h2 class="mb-3 text-success">
                    <i class="fas fa-chalkboard-teacher"></i> Kelas
                    <span class="badge bg-success rounded-pill">{{ $totalItems['classrooms'] }}</span>
                </h2>

                @forelse($classrooms as $classroom)
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-success text-white d-flex justify-content-between">
                            <h5 class="mb-0">
                                {{ $classroom->name }}
                                <small>({{ $classroom->items->count() }} item)</small>
                            </h5>
                            <div class="text-muted">{{ $classroom->description }}</div>
                        </div>

                        <div class="card-body">
                            @if ($classroom->items->isNotEmpty())
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>#</th>
                                                <th>Nama Barang</th>
                                                <th>Kategori</th>
                                                <th>Jumlah</th>
                                                {{-- <th>Deskripsi</th> --}}
                                                <th>Terakhir Diupdate</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($classroom->items as $index => $item)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $item->name }}</td>
                                                    <td>
                                                        <span class="badge bg-secondary">
                                                            {{ $item->category->name }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $item->quantity }}</td>
                                                    {{-- <td>{{ Str::limit($item->description, 50) }}</td> --}}
                                                    <td>{{ $item->updated_at->diffForHumans() }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $statusColors[$item->status] }}">
                                                            {{ ucfirst($item->status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-warning">
                                    Tidak ada item di Ruangan ini
                                </div>
                            @endif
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
        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.05);
            cursor: pointer;
        }

        .card-header {
            border-radius: 0.25rem 0.25rem 0 0 !important;
        }
    </style>
@endpush
