@extends('layouts.app')

@section('title', 'Tambah Akun')

@section('content')
<div class="container py-4" style="max-width: 600px">
    <h1 class="h3 mb-3">Tambah Akun Baru</h1>
    <form method="POST" action="{{ route('users.store') }}" class="card shadow-sm border-0 rounded-4">
        @csrf
        <div class="card-body p-4">
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama *</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email *</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password *</label>
                <input type="password" name="password" class="form-control" required minlength="6">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Role *</label>
                <select name="role" class="form-select" required>
                    <option value="operator">Operator (Tidak bisa hapus)</option>
                    <option value="admin">Admin (Akses Penuh)</option>
                </select>
            </div>
        </div>
        <div class="card-footer bg-light text-end">
            <button type="submit" class="btn btn-primary fw-bold">Simpan Akun</button>
        </div>
    </form>
</div>
@endsection