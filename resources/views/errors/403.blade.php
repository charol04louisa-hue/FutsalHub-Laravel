
@extends('layouts.app')

@section('title', 'Akses Tidak Diizinkan')

@section('content')
<style>
    .fh-403-page {
        min-height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        background: #f7faf7;
    }

    .fh-403-card {
        width: 100%;
        max-width: 620px;
        padding: 48px 32px;
        text-align: center;
        background: #ffffff;
        border: 1px solid #e5eee7;
        border-radius: 24px;
        box-shadow: 0 12px 35px rgba(24, 75, 46, 0.07);
    }

    .fh-403-icon {
        width: 88px;
        height: 88px;
        margin: 0 auto 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #e8f5ec;
        color: #168653;
        font-size: 42px;
    }

    .fh-403-code {
        margin-bottom: 10px;
        color: #168653;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 3px;
    }

    .fh-403-title {
        margin-bottom: 16px;
        color: #183b2a;
        font-size: clamp(26px, 4vw, 34px);
        font-weight: 700;
    }

    .fh-403-description {
        max-width: 460px;
        margin: 0 auto 30px;
        color: #68766d;
        font-size: 15px;
        line-height: 1.8;
    }

    .fh-403-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .fh-403-button {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-height: 46px !important;
        padding: 12px 22px !important;
        border-radius: 12px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        line-height: 1.4 !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
    }

    .fh-403-button-primary {
        background: #168653 !important;
        color: #ffffff !important;
        border: 1px solid #168653 !important;
    }

    .fh-403-button-primary:hover {
        background: #116b42 !important;
        color: #ffffff !important;
        border-color: #116b42 !important;
        transform: translateY(-1px);
    }

    .fh-403-button-secondary {
        background: #ffffff !important;
        color: #168653 !important;
        border: 1px solid #d5e6da !important;
    }

    .fh-403-button-secondary:hover {
        background: #f0f8f2 !important;
        color: #116b42 !important;
        border-color: #b9d8c3 !important;
    }

    @media (max-width: 576px) {
        .fh-403-card {
            padding: 36px 22px;
        }

        .fh-403-actions {
            flex-direction: column;
        }

        .fh-403-button {
            width: 100% !important;
        }
    }
</style>

<div class="fh-403-page">
    <div class="fh-403-card">

        <div class="fh-403-icon" aria-hidden="true">
            <i class="bi bi-shield-lock"></i>
        </div>

        <div class="fh-403-code">
            ERROR 403
        </div>

        <h1 class="fh-403-title">
            Akses Tidak Diizinkan
        </h1>

        <p class="fh-403-description">
            Maaf, akun Anda tidak memiliki izin untuk mengakses halaman ini.
            Silakan kembali ke halaman utama atau gunakan akun dengan hak
            akses yang sesuai.
        </p>

        <div class="fh-403-actions">
            <a href="{{ url('/') }}"
               class="fh-403-button fh-403-button-primary">
                <i class="bi bi-house-door me-2"></i>
                Halaman Utama
            </a>

            <a href="javascript:history.back()"
               class="fh-403-button fh-403-button-secondary">
                Kembali
            </a>
        </div>

    </div>
</div>
@endsection
