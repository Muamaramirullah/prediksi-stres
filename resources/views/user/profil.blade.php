{{-- resources/views/user/profil.blade.php --}}

@php
    $profileUser = $userProfile ?? auth()->user();

    $nama = $profileUser->name ?? 'Mahasiswa';
    $email = $profileUser->email ?? '-';

    $inisial = strtoupper(
        mb_substr($nama, 0, 1)
    );

    $tanggalBergabung = $profileUser->created_at
        ? $profileUser->created_at->format('d F Y')
        : '-';
@endphp

<style>
    .tenangku-profile {
        width: 100%;
        color: var(--text-primary, #243746);
        animation: tenangkuProfileFade .35s ease;
    }

    @keyframes tenangkuProfileFade {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .tenangku-profile * {
        box-sizing: border-box;
    }

    .tenangku-profile-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 25px;
    }

    .tenangku-profile-eyebrow {
        color: #0f766e;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 1.2px;
        margin-bottom: 9px;
    }

    .tenangku-profile-title {
        margin: 0 0 9px;
        color: var(--text-primary, #173b3b);
        font-size: clamp(24px, 3vw, 31px);
        font-weight: 800;
    }

    .tenangku-profile-subtitle {
        margin: 0;
        color: var(--text-secondary, #718096);
        font-size: 14px;
        line-height: 1.8;
    }

    .tenangku-profile-header-icon {
        display: flex;
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        background: linear-gradient(135deg, #d8f5ef, #e8f7f5);
        font-size: 27px;
    }

    .tenangku-profile-grid {
        display: grid;
        grid-template-columns: minmax(0, .85fr) minmax(0, 1.5fr);
        gap: 22px;
        align-items: start;
    }

    .tenangku-profile-card {
        padding: 25px;
        border: 1px solid var(--border-color, #e5eeee);
        border-radius: 20px;
        background: var(--card-bg, #ffffff);
        box-shadow: 0 5px 22px rgba(15, 76, 72, .045);
        margin-bottom: 22px;
    }

    .tenangku-profile-avatar {
        display: flex;
        width: 94px;
        height: 94px;
        align-items: center;
        justify-content: center;
        margin: 4px auto 16px;
        border-radius: 28px;
        background: linear-gradient(135deg, #0a5c55, #18a397);
        color: white;
        font-size: 36px;
        font-weight: 800;
        box-shadow: 0 8px 20px rgba(15, 118, 110, .2);
    }

    .tenangku-profile-name {
        margin: 0 0 6px;
        text-align: center;
        font-size: 19px;
        font-weight: 800;
        color: var(--text-primary, #243746);
        overflow-wrap: anywhere;
    }

    .tenangku-profile-email {
        margin: 0;
        text-align: center;
        color: var(--text-secondary, #718096);
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .tenangku-profile-status {
        display: flex;
        width: fit-content;
        align-items: center;
        gap: 7px;
        margin: 17px auto 0;
        padding: 7px 13px;
        border-radius: 30px;
        background: #dcfce7;
        color: #16734f;
        font-size: 11px;
        font-weight: 800;
    }

    .tenangku-profile-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #16a34a;
    }

    .tenangku-profile-divider {
        height: 1px;
        margin: 22px 0;
        background: var(--border-color, #e5eeee);
    }

    .tenangku-profile-info-title {
        margin: 0 0 17px;
        font-size: 15px;
        font-weight: 800;
        color: var(--text-primary, #243746);
    }

    .tenangku-profile-info-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid var(--border-color, #edf1f1);
        font-size: 13px;
    }

    .tenangku-profile-info-row:last-child {
        border-bottom: 0;
    }

    .tenangku-profile-info-label {
        color: var(--text-secondary, #718096);
    }

    .tenangku-profile-info-value {
        color: var(--text-primary, #243746);
        font-weight: 700;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .tenangku-profile-form-title {
        margin: 0 0 7px;
        color: var(--text-primary, #243746);
        font-size: 17px;
        font-weight: 800;
    }

    .tenangku-profile-form-description {
        margin: 0 0 23px;
        color: var(--text-secondary, #718096);
        font-size: 13px;
        line-height: 1.7;
    }

    .tenangku-profile-field {
        margin-bottom: 19px;
    }

    .tenangku-profile-label {
        display: block;
        margin-bottom: 8px;
        color: var(--text-primary, #354b50);
        font-size: 13px;
        font-weight: 700;
    }

    .tenangku-profile-input {
        display: block;
        width: 100%;
        min-height: 46px;
        padding: 12px 14px;
        border: 1px solid var(--border-color, #dce8e6);
        border-radius: 11px;
        outline: none;
        background: var(--input-bg, #ffffff);
        color: var(--text-primary, #243746);
        font-family: inherit;
        font-size: 14px;
        transition: border-color .2s, box-shadow .2s;
    }

    .tenangku-profile-input:focus {
        border-color: #0f766e;
        box-shadow: 0 0 0 3px rgba(15, 118, 110, .10);
    }

    .tenangku-profile-error {
        display: block;
        margin-top: 6px;
        color: #dc2626;
        font-size: 12px;
    }

    .tenangku-profile-button {
        display: inline-flex;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 19px;
        border: 0;
        border-radius: 11px;
        background: #0f766e;
        color: white;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
        transition: background .2s, transform .2s;
    }

    .tenangku-profile-button:hover {
        background: #0b5e58;
        transform: translateY(-2px);
    }

    .tenangku-profile-alert {
        margin-bottom: 20px;
        padding: 13px 15px;
        border: 1px solid #bbebd2;
        border-radius: 11px;
        background: #effcf4;
        color: #16734f;
        font-size: 13px;
        line-height: 1.6;
    }

    .tenangku-profile-security {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 17px;
        border: 1px solid #dbeafe;
        border-radius: 14px;
        background: #f0f7ff;
    }

    .tenangku-profile-security-icon {
        font-size: 21px;
    }

    .tenangku-profile-security h4 {
        margin: 0 0 6px;
        color: #244b70;
        font-size: 13px;
    }

    .tenangku-profile-security p {
        margin: 0;
        color: #55718a;
        font-size: 12px;
        line-height: 1.7;
    }

    @media (max-width: 850px) {
        .tenangku-profile-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .tenangku-profile-card {
            padding: 18px;
        }

        .tenangku-profile-header-icon {
            width: 46px;
            height: 46px;
            flex-basis: 46px;
        }

        .tenangku-profile-info-row {
            flex-direction: column;
            gap: 5px;
        }

        .tenangku-profile-info-value {
            text-align: left;
        }

        .tenangku-profile-button {
            width: 100%;
        }
    }
</style>

<div class="tenangku-profile">

    {{-- Header --}}
    <div class="tenangku-profile-header">
        <div>
            <div class="tenangku-profile-eyebrow">
                PENGATURAN AKUN
            </div>

            <h1 class="tenangku-profile-title">
                Profil Saya
            </h1>

            <p class="tenangku-profile-subtitle">
                Kelola informasi pribadi dan perbarui data akun TenangKu kamu.
            </p>
        </div>

        <div class="tenangku-profile-header-icon">
            👤
        </div>
    </div>

    {{-- Notifikasi berhasil --}}
    @if (session('status') === 'profile-updated')
        <div class="tenangku-profile-alert">
            <strong>Berhasil!</strong>
            Informasi profil kamu telah berhasil diperbarui.
        </div>
    @endif

    <div class="tenangku-profile-grid">

        {{-- Kartu informasi akun --}}
        <div>

            <section class="tenangku-profile-card">

                <div class="tenangku-profile-avatar">
                    {{ $inisial }}
                </div>

                <h2 class="tenangku-profile-name">
                    {{ $nama }}
                </h2>

                <p class="tenangku-profile-email">
                    {{ $email }}
                </p>

                <div class="tenangku-profile-status">
                    <span class="tenangku-profile-status-dot"></span>
                    Akun Aktif
                </div>

                <div class="tenangku-profile-divider"></div>

                <h3 class="tenangku-profile-info-title">
                    Informasi Akun
                </h3>

                <div class="tenangku-profile-info-row">
                    <span class="tenangku-profile-info-label">
                        Nama Lengkap
                    </span>

                    <span class="tenangku-profile-info-value">
                        {{ $nama }}
                    </span>
                </div>

                <div class="tenangku-profile-info-row">
                    <span class="tenangku-profile-info-label">
                        Email
                    </span>

                    <span class="tenangku-profile-info-value">
                        {{ $email }}
                    </span>
                </div>

                <div class="tenangku-profile-info-row">
                    <span class="tenangku-profile-info-label">
                        Status
                    </span>

                    <span class="tenangku-profile-info-value">
                        Mahasiswa
                    </span>
                </div>

                <div class="tenangku-profile-info-row">
                    <span class="tenangku-profile-info-label">
                        Bergabung Sejak
                    </span>

                    <span class="tenangku-profile-info-value">
                        {{ $tanggalBergabung }}
                    </span>
                </div>

            </section>

            <section class="tenangku-profile-security">

                <div class="tenangku-profile-security-icon">
                    🔒
                </div>

                <div>
                    <h4>Keamanan Akun</h4>

                    <p>
                        Jaga kerahasiaan informasi akun kamu. Jangan
                        membagikan kata sandi kepada orang lain.
                    </p>
                </div>

            </section>

        </div>

        {{-- Form edit profil --}}
        <section class="tenangku-profile-card">

            <h3 class="tenangku-profile-form-title">
                Edit Informasi Profil
            </h3>

            <p class="tenangku-profile-form-description">
                Perbarui nama dan alamat email yang digunakan pada akun TenangKu.
            </p>

            <form method="POST" action="{{ route('profile.update') }}">

                @csrf
                @method('PATCH')

                {{-- Nama --}}
                <div class="tenangku-profile-field">

                    <label
                        for="profile-name"
                        class="tenangku-profile-label"
                    >
                        Nama Lengkap
                    </label>

                    <input
                        id="profile-name"
                        type="text"
                        name="name"
                        class="tenangku-profile-input"
                        value="{{ old('name', $nama) }}"
                        required
                        autocomplete="name"
                    >

                    @error('name')
                        <span class="tenangku-profile-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                {{-- Email --}}
                <div class="tenangku-profile-field">

                    <label
                        for="profile-email"
                        class="tenangku-profile-label"
                    >
                        Alamat Email
                    </label>

                    <input
                        id="profile-email"
                        type="email"
                        name="email"
                        class="tenangku-profile-input"
                        value="{{ old('email', $email) }}"
                        required
                        autocomplete="username"
                    >

                    @error('email')
                        <span class="tenangku-profile-error">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <button
                    type="submit"
                    class="tenangku-profile-button"
                >
                    <span>✓</span>
                    Simpan Perubahan
                </button>

            </form>

        </section>

    </div>

</div>