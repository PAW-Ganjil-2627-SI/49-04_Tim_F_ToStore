
@extends('admin.layouts.app')

@section('title', 'Tambah Pengguna')
@section('page-heading', 'Tambah Pengguna')

@section('content')

<div class="dashboard-page">

    <div class="dashboard-welcome">
        <div>
            <span class="dashboard-label">USER MANAGEMENT</span>
            <h1>Tambah Pengguna</h1>
            <p>Buat akun baru untuk admin atau pelanggan ToStore.</p>
        </div>
    </div>

    <div class="dashboard-table" style="padding: 25px;">

        <div class="dashboard-table-header">
            <div>
                <h3>Informasi Akun</h3>
                <p>Lengkapi informasi pengguna yang ingin ditambahkan.</p>
            </div>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >
                @error('name')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                >
                @error('email')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="telepon">Nomor Telepon</label>
                <input
                    type="text"
                    id="telepon"
                    name="telepon"
                    value="{{ old('telepon') }}"
                    placeholder="Masukkan nomor telepon"
                >
                @error('telepon')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                >
                @error('password')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <div class="form-group">
                <label for="role">Role Pengguna</label>
                <select id="role" name="role" required>
                    <option value="">Pilih Role</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>
                    <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>
                        Customer
                    </option>
                </select>
                @error('role')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div style="display: flex; gap: 12px; margin-top: 25px;">
                <a href="{{ route('admin.users.index') }}" class="dashboard-view-all">
                    Kembali
                </a>

                <button type="submit" class="checkout-button">
                    Buat Pengguna
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
