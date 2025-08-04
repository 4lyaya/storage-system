@extends('layouts.super_admin')
@section('title', 'Edit Item')

@section('content')
    <div class="container-fluid">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between py-3">
                <h5 class="m-0 fw-bold">
                    <i class="fas fa-edit me-2"></i>Edit Item
                </h5>
                <a href="{{ route('super-admin.items.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>

            <div class="card-body">
                <form action="{{ route('super-admin.items.update', $item->id) }}" method="POST" class="needs-validation"
                    novalidate>
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        <!-- Nama Item -->
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label fw-semibold">Nama Item</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light-primary border-end-0">
                                        <i class="fas fa-box text-primary"></i>
                                    </span>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        name="name" value="{{ old('name', $item->name) }}"
                                        placeholder="Masukkan nama item" required>
                                    @error('name')
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Lokasi -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label fw-semibold">Lokasi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light-primary">
                                        <i class="fas fa-map-marker-alt text-primary"></i>
                                    </span>
                                    <select class="form-select @error('location_id') is-invalid @enderror"
                                        name="location_id" required>
                                        <optgroup label="Lab Komputer" class="text-primary fw-semibold">
                                            @foreach ($locations['lab'] as $lab)
                                                <option value="{{ $lab->id }}"
                                                    {{ old('location_id', $item->location_id) == $lab->id ? 'selected' : '' }}>
                                                    {{ $lab->name }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                        <optgroup label="Ruang Kelas" class="text-success fw-semibold">
                                            @foreach ($locations['classroom'] as $class)
                                                <option value="{{ $class->id }}"
                                                    {{ old('location_id', $item->location_id) == $class->id ? 'selected' : '' }}>
                                                    {{ $class->name }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    </select>
                                    @error('location_id')
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label fw-semibold">Status</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light-primary">
                                        <i class="fas fa-info-circle text-primary"></i>
                                    </span>
                                    <select class="form-select @error('status') is-invalid @enderror" name="status"
                                        required>
                                        <option value="baru"
                                            {{ old('status', $item->status) == 'baru' ? 'selected' : '' }}>
                                            <i class="fas fa-star text-success me-2"></i>Baru
                                        </option>
                                        <option value="dipakai"
                                            {{ old('status', $item->status) == 'dipakai' ? 'selected' : '' }}>
                                            <i class="fas fa-check-circle text-primary me-2"></i>Dipakai
                                        </option>
                                        <option value="diperbaiki"
                                            {{ old('status', $item->status) == 'diperbaiki' ? 'selected' : '' }}>
                                            <i class="fas fa-tools text-warning me-2"></i>Diperbaiki
                                        </option>
                                        <option value="rusak"
                                            {{ old('status', $item->status) == 'rusak' ? 'selected' : '' }}>
                                            <i class="fas fa-exclamation-triangle text-danger me-2"></i>Rusak
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Kategori -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label fw-semibold">Kategori</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light-primary">
                                        <i class="fas fa-tag text-primary"></i>
                                    </span>
                                    <select class="form-select @error('category_id') is-invalid @enderror"
                                        name="category_id" required>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Jumlah -->
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label fw-semibold">Jumlah</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light-primary">
                                        <i class="fas fa-hashtag text-primary"></i>
                                    </span>
                                    <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                                        name="quantity" value="{{ old('quantity', $item->quantity) }}" min="1"
                                        required>
                                    @error('quantity')
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-5 gap-3">
                        <button type="reset" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-undo me-2"></i>Reset
                        </button>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .form-group {
            margin-bottom: 1.5rem;
        }

        .input-group-text {
            border-right: 0;
            transition: all 0.3s ease;
        }

        .form-control:focus+.input-group-text {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        optgroup {
            font-style: normal;
            padding: 0.5rem 0;
        }

        optgroup[label="Lab Komputer"] {
            border-top: 2px solid var(--bs-primary);
        }

        optgroup[label="Ruang Kelas"] {
            border-top: 2px solid var(--bs-success);
        }

        .needs-validation .form-control:invalid,
        .needs-validation .form-select:invalid {
            border-color: #dc3545;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Validasi form
        (() => {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')

            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
@endpush
