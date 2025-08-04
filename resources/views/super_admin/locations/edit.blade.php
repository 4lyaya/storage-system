@extends('layouts.super_admin')

@section('title', 'Edit Ruangan')

@section('content')
    <div class="container-fluid">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between py-3">
                <div class="d-flex align-items-center">
                    <i class="fas fa-map-marker-alt fs-3 me-3"></i>
                    <h4 class="m-0 fw-bold">Edit Ruangan</h4>
                </div>
                <a href="{{ route('super-admin.locations.index') }}" class="btn btn-light btn-sm shadow-sm"
                    data-bs-toggle="tooltip" title="Kembali ke Daftar Ruangan">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>

            <div class="card-body">
                <form action="{{ route('super-admin.locations.update', $location->id) }}" method="POST"
                    class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        <!-- Nama Ruangan -->
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name" class="form-label fw-bold">
                                    <i class="fas fa-map-marker-alt me-2"></i>Nama Ruangan
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $location->name) }}" required
                                    autofocus placeholder="Contoh: Lab Komputer 1">
                                @error('name')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Tipe Ruangan -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-tag me-2"></i>Tipe Ruangan
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="type" id="lab"
                                            value="lab" {{ old('type', $location->type) == 'lab' ? 'checked' : '' }}
                                            required>
                                        <label class="form-check-label text-primary fw-medium" for="lab">
                                            <i class="fas fa-flask me-2"></i>Lab
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="type" id="classroom"
                                            value="classroom"
                                            {{ old('type', $location->type) == 'classroom' ? 'checked' : '' }}>
                                        <label class="form-check-label text-success fw-medium" for="classroom">
                                            <i class="fas fa-chalkboard me-2"></i>Kelas
                                        </label>
                                    </div>
                                </div>
                                @error('type')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="col-12">
                            <div class="d-flex justify-content-end gap-3">
                                <button type="reset" class="btn btn-secondary px-4 py-2 rounded-pill">
                                    <i class="fas fa-undo me-2"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill">
                                    <i class="fas fa-save me-2"></i>Perbarui
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .card {
            border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }

        .card-header {
            border-radius: 0.5rem 0.5rem 0 0;
        }

        .form-label {
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 0.375rem;
            padding: 0.75rem 1rem;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #3b7ddd;
            box-shadow: 0 0 0 3px rgba(59, 125, 221, 0.1);
        }

        .btn {
            border-radius: 0.375rem;
            padding: 0.5rem 1.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(59, 125, 221, 0.2);
        }

        .invalid-feedback {
            display: block;
            margin-top: 0.5rem;
        }

        .form-check-input {
            margin-top: 0.3em;
        }

        @media (max-width: 768px) {
            .card-header {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 1rem;
            }

            .d-flex.justify-content-end {
                flex-direction: column;
                gap: 1rem;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Bootstrap Form Validation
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
