@extends('layouts.super_admin')

@section('title', 'Tambah Kategori Baru')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between py-3">
                <div class="d-flex align-items-center">
                    <i class="fas fa-tags fs-4 me-3"></i>
                    <h5 class="m-0 fw-bold">Tambah Kategori Baru</h5>
                </div>
                <a href="{{ route('super-admin.categories.index') }}" class="btn btn-light btn-sm shadow-sm"
                    data-bs-toggle="tooltip" title="Kembali ke Daftar Kategori">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>

            <div class="card-body">
                <form action="{{ route('super-admin.categories.store') }}" method="POST" class="needs-validation"
                    novalidate>
                    @csrf

                    <div class="row g-4">
                        <!-- Nama Kategori -->
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name" class="form-label fw-bold">
                                    <i class="fas fa-tag me-2"></i>Nama Kategori
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name') }}" required autofocus
                                    placeholder="Masukkan nama kategori">
                                @error('name')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="col-12">
                            <div class="d-flex justify-content-end gap-2">
                                <button type="reset" class="btn btn-secondary px-4">
                                    <i class="fas fa-undo me-2"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-save me-2"></i>Simpan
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
    </style>
@endpush

@push('scripts')
    <script>
        // Bootstrap Form Validation
        (() => {
            'use strict'

            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            const forms = document.querySelectorAll('.needs-validation')

            // Loop over them and prevent submission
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
