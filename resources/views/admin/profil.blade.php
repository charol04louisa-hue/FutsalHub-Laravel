@extends('layouts.app')

@section('title', 'Profil Admin')

@push('styles')
<style>
    .admin-profil {
        --green: #168653;
        --green-dark: #116c42;
        --muted: #718096;
        --border: #e8eee9;
        color: #24352b;
    }

    .admin-profil .page-heading {
        margin-bottom: 24px;
    }

    .admin-profil .page-title {
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .admin-profil .page-subtitle {
        color: var(--muted);
        font-size: 13px;
        margin-bottom: 0;
    }

    .admin-profil .content-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 22px;
    }

    .admin-profil .section-title {
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .admin-profil .section-subtitle {
        color: var(--muted);
        font-size: 12px;
        margin-bottom: 22px;
    }

    .admin-profil .form-label {
        color: #374151;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .admin-profil .form-control {
        border: 1px solid #dfe7e1;
        border-radius: 9px;
        padding: 11px 13px;
        font-size: 13px;
        color: #24352b;
    }

    .admin-profil .form-control:focus {
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(22, 134, 83, .10);
    }

    .admin-profil .btn-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--green);
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 11px 18px;
        font-size: 13px;
        font-weight: 700;
        transition: .2s ease;
    }

    .admin-profil .btn-save:hover {
        background: var(--green-dark);
        color: #fff;
    }

    .admin-profil .profile-avatar {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: #e8f5ed;
        color: var(--green);
        font-size: 23px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .admin-profil .profile-name {
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .admin-profil .profile-email {
        color: var(--muted);
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .admin-profil .field-error {
        color: #dc3545;
        font-size: 11px;
        margin-top: 6px;
    }

    .admin-profil .password-wrapper {
        position: relative;
    }

    .admin-profil .password-wrapper .form-control {
        padding-right: 75px;
    }

    .admin-profil .password-toggle {
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: var(--green);
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        padding: 5px;
    }

    .admin-profil .password-toggle:hover {
        color: var(--green-dark);
    }

    @media (max-width: 576px) {
        .admin-profil .content-card {
            padding: 18px;
        }

        .admin-profil .page-title {
            font-size: 21px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid admin-profil py-4">

    <div class="page-heading">
        <h1 class="page-title">Profil Admin</h1>
        <p class="page-subtitle">
            Kelola informasi akun dan keamanan password kamu.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close"
                data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div class="fw-bold mb-1">
                Periksa kembali data yang kamu masukkan.
            </div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Informasi Profil --}}
    <div class="content-card">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="profile-avatar">
                {{ strtoupper(substr($user->nama_lengkap ?? 'A', 0, 1)) }}
            </div>

            <div>
                <div class="profile-name">
                    {{ $user->nama_lengkap }}
                </div>
                <div class="profile-email">
                    {{ $user->email }}
                </div>
                <span class="badge bg-success-subtle text-success mt-2">
                    Administrator
                </span>
            </div>
        </div>

        <h2 class="section-title">Informasi Profil</h2>
        <p class="section-subtitle">
            Perbarui informasi akun Admin kamu.
        </p>

        <form action="{{ route('admin.profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_lengkap" class="form-label">
                        Nama Lengkap
                    </label>
                    <input
                        type="text"
                        class="form-control @error('nama_lengkap') is-invalid @enderror"
                        id="nama_lengkap"
                        name="nama_lengkap"
                        value="{{ old('nama_lengkap', $user->nama_lengkap) }}"
                        maxlength="120"
                        required
                    >
                    @error('nama_lengkap')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        maxlength="190"
                        required
                    >
                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="nomor_telepon" class="form-label">
                        Nomor Telepon
                    </label>
                    <input
                        type="text"
                        class="form-control @error('nomor_telepon') is-invalid @enderror"
                        id="nomor_telepon"
                        name="nomor_telepon"
                        value="{{ old('nomor_telepon', $user->nomor_telepon) }}"
                        maxlength="30"
                    >
                    @error('nomor_telepon')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn-save">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Keamanan Password --}}
    <div class="content-card">
        <h2 class="section-title">Keamanan Password</h2>
        <p class="section-subtitle">
            Gunakan password yang kuat dan jangan membagikannya kepada orang lain.
        </p>

        <form action="{{ route('admin.profil.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-12">
                    <label for="password_lama" class="form-label">
                        Password Lama
                    </label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            class="form-control @error('password_lama') is-invalid @enderror"
                            id="password_lama"
                            name="password_lama"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('password_lama', this)"
                            aria-label="Tampilkan password lama"
                        >
                            Show
                        </button>
                    </div>

                    @error('password_lama')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="password_baru" class="form-label">
                        Password Baru
                    </label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            class="form-control @error('password_baru') is-invalid @enderror"
                            id="password_baru"
                            name="password_baru"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('password_baru', this)"
                            aria-label="Tampilkan password baru"
                        >
                            Show
                        </button>
                    </div>

                    <div class="form-text">
                        Minimal 8 karakter.
                    </div>

                    @error('password_baru')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="password_baru_confirmation" class="form-label">
                        Konfirmasi Password Baru
                    </label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            class="form-control"
                            id="password_baru_confirmation"
                            name="password_baru_confirmation"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('password_baru_confirmation', this)"
                            aria-label="Tampilkan konfirmasi password"
                        >
                            Show
                        </button>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn-save">
                    Ganti Password
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);

        if (!input) {
            return;
        }

        const isHidden = input.type === 'password';

        input.type = isHidden ? 'text' : 'password';
        button.textContent = isHidden ? 'Hide' : 'Show';

        button.setAttribute(
            'aria-label',
            isHidden ? 'Sembunyikan password' : 'Tampilkan password'
        );
    }
</script>
@endsection
