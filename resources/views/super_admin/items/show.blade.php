@extends('layouts.super_admin')
@section('title', 'Detail')
@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="display-6 fw-bold text-primary">
                        Detail Inventori
                    </h1>
                    <a href="{{ url()->previous() }}" class="btn btn-warning">
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Informasi Utama</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <dl class="row mb-0">
                                    <dt class="col-sm-4 text-muted">Nama Item</dt>
                                    <dd class="col-sm-8">{{ $item->name }}</dd>

                                    <dt class="col-sm-4 text-muted">Kategori</dt>
                                    <dd class="col-sm-8">
                                        <span class="badge bg-info">
                                            {{ $item->category->name }}
                                        </span>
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
                                        <span class="badge bg-secondary">
                                            {{ $item->quantity }}
                                        </span>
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

                <div class="card shadow-sm border-0 mt-4">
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
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Riwayat Sistem</h5>
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-5 text-muted">Dibuat Pada</dt>
                            <dd class="col-sm-7">
                                {{ $item->created_at->translatedFormat('d F Y H:i') }}
                            </dd>

                            <dt class="col-sm-5 text-muted">Diperbarui Pada</dt>
                            <dd class="col-sm-7">
                                {{ $item->updated_at->translatedFormat('d F Y H:i') }}
                            </dd>

                            @if ($item->deleted_at)
                                <dt class="col-sm-5 text-muted">Dihapus Pada</dt>
                                <dd class="col-sm-7 text-danger">
                                    {{ $item->deleted_at->translatedFormat('d F Y H:i') }}
                                </dd>
                            @endif
                        </dl>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mt-4">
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
    </style>
@endpush
