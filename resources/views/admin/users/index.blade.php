
@extends('admin.layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page-heading', 'Manajemen Pengguna')

@section('content')

<div class="dashboard-page">

    <div class="dashboard-welcome">
        <div>
            <span class="dashboard-label">USER MANAGEMENT</span>
            <h1>Manajemen Pengguna</h1>
            <p>Kelola akun admin dan pelanggan yang terdaftar di ToStore.</p>
        </div>

        <a href="{{ route('admin.users.create') }}" class="dashboard-view-all">
            + Tambah Pengguna
        </a>
    </div>

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="dashboard-table">

        <div class="dashboard-table-header">
            <div>
                <h3>Daftar Pengguna</h3>
                <p>Total {{ $users->count() }} pengguna terdaftar.</p>
            </div>
        </div>

        <div class="dashboard-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Role</th>
                        <th>Tanggal Bergabung</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="product-name">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->telepon ?? '-' }}</td>
                            <td>
                                <span class="product-status {{ $user->role }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>
                                {{ $user->created_at?->format('d/m/Y') ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-product">
                                Belum ada pengguna terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
