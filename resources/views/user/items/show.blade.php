@extends('layouts.user')
@section('title', 'Detail')

@section('content')
    <div class="min-vh-100 d-flex flex-column">
        <div class="container-fluid flex-grow-1">
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="display-6 fw-bold text-primary">Detail Inventori</h1>
                        <a href="{{ url()->previous() }}" class="btn btn-warning">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Informasi Utama</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <dl class="row mb-0">
                                        <dt class="col-sm-4 text-muted">Nama Item</dt>
                                        <dd class="col-sm-8 fw-bold">{{ $item->name }}</dd>

                                        <dt class="col-sm-4 text-muted">Kategori</dt>
                                        <dd class="col-sm-8">
                                            <span class="badge bg-info">{{ $item->category->name }}</span>
                                        </dd>

                                        <dt class="col-sm-4 text-muted">Lokasi</dt>
                                        <dd class="col-sm-8">{{ $item->location->name }}</dd>
                                    </dl>
                                </div>

                                <div class="col-md-6">
                                    <dl class="row mb-0">
                                        <dt class="col-sm-4 text-muted">Status</dt>
                                        <dd class="col-sm-8">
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
                                        </dd>

                                        <dt class="col-sm-4 text-muted">Jumlah</dt>
                                        <dd class="col-sm-8">
                                            <span class="badge bg-secondary">{{ $item->quantity }}</span>
                                        </dd>

                                        <dt class="col-sm-4 text-muted">Kode Inventaris</dt>
                                        <dd class="col-sm-8">
                                            <code>{{ $item->inventory_number }}</code>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Deskripsi & Catatan</h5>
                        </div>
                        <div class="card-body">
                            @if ($item->description)
                                <div class="mb-3">
                                    <p class="text-muted mb-1">Deskripsi:</p>
                                    <p class="mb-0">{{ $item->description }}</p>
                                </div>
                            @endif

                            @if ($item->notes)
                                <div class="mb-3">
                                    <p class="text-muted mb-1">Catatan Khusus:</p>
                                    <p class="mb-0">{{ $item->notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div> --}}
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Riwayat Sistem</h5>
                        </div>
                        <div class="card-body">
                            <dl class="row mb-0">
                                <dt class="col-sm-5 text-muted">Dibuat Pada</dt>
                                <dd class="col-sm-7">
                                    {{ $item->created_at->setTimezone('Asia/Jakarta')->translatedFormat('d M Y') }}
                                    {{ $item->created_at->setTimezone('Asia/Jakarta')->format('H:i') }} WIB</dd>

                                <dt class="col-sm-5 text-muted">Diperbarui Pada</dt>
                                <dd class="col-sm-7">
                                    {{ $item->updated_at->setTimezone('Asia/Jakarta')->translatedFormat('d M Y') }}
                                    {{ $item->updated_at->setTimezone('Asia/Jakarta')->format('H:i') }} WIB</dd>

                                {{-- @if ($item->deleted_at)
                                    <dt class="col-sm-5 text-muted">Dihapus Pada</dt>
                                    <dd class="col-sm-7 text-danger">
                                        {{ $item->deleted_at->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') }}
                                        ({{ $item->deleted_at->setTimezone('Asia/Jakarta')->diffForHumans() }})</dd>
                                @endif --}}
                            </dl>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Dokumentasi</h5>
                        </div>
                        <div class="card-body">
                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="Foto Inventori"
                                    class="img-fluid rounded">
                            @else
                                <div class="text-center text-muted py-4">
                                    <p>Tidak ada gambar tersedia</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer -->
        <footer class="footer mt-auto py-4 bg-light border-top">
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
        </footer>
    </div>
@endsection

@push('styles')
    <style>
        .card {
            border-radius: 0.75rem;
        }

        .card-header {
            border-radius: 0.75rem 0.75rem 0 0 !important;
            padding: 1rem 1.5rem;
        }

        dt {
            font-weight: 500;
        }

        dd {
            margin-bottom: 0.8rem;
        }

        .img-fluid {
            max-height: 250px;
            object-fit: cover;
        }

        /* Additional styles for better UX */
        .badge {
            font-size: 0.9rem;
        }

        .text-muted {
            font-size: 0.9rem;
        }

        .container-fluid {
            padding: 20px;
        }

        .row {
            margin-bottom: 20px;
        }

        .card-body {
            padding: 1.5rem;
        }

        .card-header h5 {
            margin: 0;
        }

        .fw-bold {
            font-weight: 600;
        }

        /* Footer Styles */
        .footer {
            background-color: #f8f9fa;
            border-top: 1px solid rgba(0, 0, 0, 0.1);
            width: 100%;
        }

        .hover-primary {
            transition: color 0.3s ease;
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
        }

        /* Tambahkan ini untuk layout */
        .min-vh-100 {
            min-height: 100vh;
        }

        .flex-grow-1 {
            flex-grow: 1;
        }
    </style>
@endpush
