@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                
                {{-- Bagian Atas: Info Profil --}}
                <div class="card-body p-4 text-center border-bottom">
                    <div class="mb-3">
                        <div class="bg-primary text-white rounded-circle d-inline-flex justify-content-center align-items-center" style="width: 80px; height: 80px; font-size: 32px;">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                    <h4 class="fw-bold">{{ Auth::user()->name }}</h4>
                    <p class="text-muted mb-1">{{ Auth::user()->email }}</p>
                    <span class="badge bg-secondary">{{ ucfirst(Auth::user()->role) }}</span>
                </div>

                {{-- Bagian Bawah: Form Edit Profil --}}
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Informasi Akun</h5>

                    {{-- Pesan Sukses --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Pesan Error --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" class="form-control" required>
                        </div>

                        <hr class="my-4">
                        <h6 class="fw-bold text-muted mb-3">Ganti Password (Opsional)</h6>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak ingin ganti password">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ketik ulang password baru">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Perubahan</button>
                        </div>
                    </form>
                    
                    {{-- Tombol Logout --}}
                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100 fw-bold">Logout</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection