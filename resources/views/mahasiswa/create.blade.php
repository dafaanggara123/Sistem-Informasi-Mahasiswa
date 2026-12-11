
@extends('layouts.sim')

@section('title', 'Tambah Mahasiswa')

@section('content')

<style>
    .student-create {
        --navy: #202C39;
        --teal: #547C78;
        --bronze: #B77B61;
        --muted: #82909E;
        --border: #E8EBEF;

        display: grid;
        gap: 23px;
        padding-bottom: 22px;
        color: var(--navy);
    }

    /* HEADER */
    .student-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: 28px 30px;
        border-radius: 15px;
        background: linear-gradient(125deg, #202C39, #30495B);
        box-shadow: 0 9px 25px rgba(32,44,57,.11);
        animation: studentFade .55s ease both;
    }

    .student-hero::before {
        content: "";
        position: absolute;
        z-index: -1;
        width: 210px;
        height: 210px;
        right: 100px;
        top: -130px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        box-shadow:
            0 0 0 28px rgba(255,255,255,.035),
            0 0 0 58px rgba(255,255,255,.025);
    }

    .student-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 150px;
        height: 150px;
        right: -55px;
        bottom: -90px;
        background: rgba(183,123,97,.22);
        border-radius: 50%;
        filter: blur(8px);
    }

    .student-eyebrow {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #C9D7D5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 11px;
    }

    .student-eyebrow::before {
        content: "";
        width: 23px;
        height: 2px;
        background: #C7A27D;
    }

    .student-hero h1 {
        position: relative;
        z-index: 1;
        color: #FFFFFF;
        font-size: 27px;
        font-weight: 750;
        letter-spacing: -.5px;
        margin: 0 0 8px;
    }

    .student-hero p {
        position: relative;
        z-index: 1;
        color: #C3D0DA;
        font-size: 12px;
        margin: 0;
    }

    .student-hero-meta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        margin-top: 16px;
        background: rgba(255,255,255,.07);
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 20px;
        color: #D8E2E7;
        font-size: 10px;
    }

    .student-status-dot {
        width: 7px;
        height: 7px;
        background: #A8C8B6;
        border-radius: 50%;
        box-shadow: 0 0 0 4px rgba(168,200,182,.12);
    }

    /* MAIN LAYOUT */
    .student-form-card {
        padding: 26px;
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: 0 5px 20px rgba(32,44,57,.045);
        animation: studentFade .7s ease both;
    }

    .student-form-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding-bottom: 21px;
        margin-bottom: 23px;
        border-bottom: 1px solid #EDF0F3;
    }

    .student-form-header h3 {
        font-size: 16px;
        font-weight: 750;
        color: var(--navy);
        margin: 0 0 7px;
    }

    .student-form-header p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .student-form-badge {
        padding: 7px 12px;
        background: #EAF1EF;
        border-radius: 20px;
        color: var(--teal);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .5px;
        white-space: nowrap;
    }

    .student-content-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 245px;
        gap: 25px;
        align-items: start;
    }

    /* FORM FIELDS */
    .student-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 17px;
    }

    .student-field {
        display: flex;
        flex-direction: column;
        min-width: 0;
        gap: 8px;
    }

    .student-field.full {
        grid-column: 1 / -1;
    }

    .student-field label {
        color: #526176;
        font-size: 11px;
        font-weight: 750;
    }

    .student-field label span {
        color: #B85B57;
    }

    .student-input-wrap {
        position: relative;
    }

    .student-input-wrap svg {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        width: 17px;
        height: 17px;
        color: #91A0AD;
        pointer-events: none;
    }

    .student-textarea-wrap svg {
        top: 15px;
        transform: none;
    }

    .student-input {
        width: 100%;
        height: 45px;
        padding: 0 14px 0 41px;
        border: 1px solid #DDE4E9;
        border-radius: 8px;
        background: #FBFCFD;
        color: var(--navy);
        font-size: 12px;
        font-family: inherit;
        outline: none;
        transition: border-color .22s, box-shadow .22s, background .22s;
    }

    .student-input::placeholder {
        color: #A3ADB7;
    }

    .student-input:focus {
        border-color: var(--teal);
        background: #FFFFFF;
        box-shadow: 0 0 0 3px rgba(84,124,120,.11);
    }

    .student-input.is-invalid {
        border-color: #D66A65;
        background: #FFF9F8;
    }

    textarea.student-input {
        height: 108px;
        padding: 13px 14px 13px 41px;
        resize: vertical;
        line-height: 1.6;
    }

    .student-help {
        color: #9AA5B1;
        font-size: 10px;
        line-height: 1.5;
    }

    .student-error {
        color: #B44F4B;
        font-size: 10px;
    }

    /* INFORMATION PANEL */
    .student-guide {
        padding: 20px;
        border: 1px solid #E7ECEE;
        background: linear-gradient(150deg, #F7FAF9, #F3F6F7);
        border-radius: 12px;
    }

    .student-guide-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: #EAF1EF;
        color: var(--teal);
        margin-bottom: 16px;
    }

    .student-guide-icon svg {
        width: 22px;
        height: 22px;
    }

    .student-guide h4 {
        color: var(--navy);
        font-size: 13px;
        font-weight: 750;
        margin: 0 0 8px;
    }

    .student-guide > p {
        color: #82909E;
        font-size: 10px;
        line-height: 1.7;
        margin: 0 0 20px;
    }

    .student-guide-list {
        display: grid;
        gap: 15px;
    }

    .student-guide-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .student-guide-number {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        width: 23px;
        height: 23px;
        border-radius: 7px;
        background: #FFFFFF;
        border: 1px solid #E3EAE7;
        color: var(--teal);
        font-size: 10px;
        font-weight: 800;
    }

    .student-guide-item strong {
        display: block;
        color: #526176;
        font-size: 10px;
        margin-bottom: 4px;
    }

    .student-guide-item span {
        display: block;
        color: #929EAA;
        font-size: 9px;
        line-height: 1.5;
    }

    .student-guide-note {
        margin-top: 21px;
        padding: 11px;
        border-radius: 8px;
        background: #FFFFFF;
        border: 1px solid #E8EBEF;
        color: #718096;
        font-size: 9px;
        line-height: 1.6;
    }

    /* ACTIONS */
    .student-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 25px;
        padding-top: 21px;
        border-top: 1px solid #EDF0F3;
    }

    .student-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 11px 18px;
        border-radius: 8px;
        border: 1px solid transparent;
        text-decoration: none;
        cursor: pointer;
        font-family: inherit;
        font-size: 11px;
        font-weight: 750;
        transition: all .22s ease;
    }

    .student-btn:hover {
        transform: translateY(-2px);
    }

    .student-btn svg {
        width: 15px;
        height: 15px;
    }

    .student-btn-save {
        color: #FFFFFF;
        background: var(--navy);
        box-shadow: 0 4px 12px rgba(32,44,57,.13);
    }

    .student-btn-save:hover {
        color: #FFFFFF;
        background: var(--teal);
        box-shadow: 0 7px 17px rgba(84,124,120,.2);
    }

    .student-btn-back {
        color: #526176;
        background: #F1F4F6;
        border-color: #E5EAF0;
    }

    .student-btn-back:hover {
        color: var(--navy);
        background: #E5EBEF;
    }

    /* ANIMATION */
    @keyframes studentFade {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .student-create *,
        .student-create *::before,
        .student-create *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    /* RESPONSIVE */
    @media(max-width: 850px) {
        .student-content-grid {
            grid-template-columns: 1fr;
        }

        .student-guide {
            display: grid;
            grid-template-columns: auto 1fr;
            align-items: start;
            gap: 0 15px;
        }

        .student-guide-icon {
            grid-row: span 2;
        }
    }

    @media(max-width: 580px) {
        .student-hero {
            padding: 22px;
        }

        .student-hero h1 {
            font-size: 23px;
        }

        .student-form-card {
            padding: 18px;
        }

        .student-form-header {
            flex-direction: column;
        }

        .student-fields {
            grid-template-columns: 1fr;
        }

        .student-field.full {
            grid-column: auto;
        }

        .student-actions .student-btn {
            flex: 1;
        }
    }
</style>

<div class="student-create">

    {{-- HEADER --}}
    <header class="student-hero">

        <div class="student-eyebrow">
            MASTER DATA AKADEMIK
        </div>

        <h1>Tambah Mahasiswa</h1>

        <p>
            Lengkapi informasi mahasiswa untuk menambahkan data ke sistem akademik.
        </p>

        <div class="student-hero-meta">
            <span class="student-status-dot"></span>
            Formulir pendaftaran mahasiswa
        </div>

    </header>

    {{-- FORM CARD --}}
    <section class="student-form-card">

        <div class="student-form-header">

            <div>
                <h3>Formulir Data Mahasiswa</h3>

                <p>
                    Isi informasi sesuai identitas mahasiswa.
                </p>
            </div>

            <span class="student-form-badge">
                DATA BARU
            </span>

        </div>

        <div class="student-content-grid">

            {{-- FORM INPUT --}}
            <div>

                <form action="{{ route('mahasiswa.store') }}" method="POST">

                    @csrf

                    <div class="student-fields">

                        {{-- NIM --}}
                        <div class="student-field">

                            <label for="nim">
                                Nomor Induk Mahasiswa <span>*</span>
                            </label>

                            <div class="student-input-wrap">

                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="16" rx="3"/>
                                    <path d="M8 9h8M8 13h5"/>
                                </svg>

                                <input
                                    type="text"
                                    name="nim"
                                    id="nim"
                                    class="student-input @error('nim') is-invalid @enderror"
                                    value="{{ old('nim') }}"
                                    placeholder="Contoh: G.231.23.0153"
                                    required
                                >

                            </div>

                            @error('nim')
                                <span class="student-error">{{ $message }}</span>
                            @enderror

                            <span class="student-help">
                                Masukkan nomor induk mahasiswa.
                            </span>

                        </div>

                        {{-- NAMA --}}
                        <div class="student-field">

                            <label for="nama">
                                Nama Mahasiswa <span>*</span>
                            </label>

                            <div class="student-input-wrap">

                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M4 21a8 8 0 0 1 16 0"/>
                                </svg>

                                <input
                                    type="text"
                                    name="nama"
                                    id="nama"
                                    class="student-input @error('nama') is-invalid @enderror"
                                    value="{{ old('nama') }}"
                                    placeholder="Nama lengkap mahasiswa"
                                    required
                                >

                            </div>

                            @error('nama')
                                <span class="student-error">{{ $message }}</span>
                            @enderror

                            <span class="student-help">
                                Gunakan nama lengkap sesuai identitas.
                            </span>

                        </div>

                        {{-- PRODI --}}
                        <div class="student-field">

                            <label for="prodi">Program Studi</label>

                            <div class="student-input-wrap">

                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 19.5V4.5A1.5 1.5 0 0 1 5.5 3H20v18H5.5A1.5 1.5 0 0 1 4 19.5Z"/>
                                    <path d="M8 7h8M8 11h6"/>
                                </svg>

                                <input
                                    type="text"
                                    name="prodi"
                                    id="prodi"
                                    class="student-input @error('prodi') is-invalid @enderror"
                                    value="{{ old('prodi') }}"
                                    placeholder="Teknik Informatika"
                                >

                            </div>

                            @error('prodi')
                                <span class="student-error">{{ $message }}</span>
                            @enderror

                        </div>

                        {{-- ANGKATAN --}}
                        <div class="student-field">

                            <label for="angkatan">Tahun Angkatan</label>

                            <div class="student-input-wrap">

                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                                    <path d="M16 3v4M8 3v4M3 10h18"/>
                                </svg>

                                <input
                                    type="text"
                                    name="angkatan"
                                    id="angkatan"
                                    class="student-input @error('angkatan') is-invalid @enderror"
                                    value="{{ old('angkatan') }}"
                                    placeholder="Contoh: 2023"
                                >

                            </div>

                            @error('angkatan')
                                <span class="student-error">{{ $message }}</span>
                            @enderror

                        </div>

                        {{-- EMAIL --}}
                        <div class="student-field full">

                            <label for="email">Alamat Email</label>

                            <div class="student-input-wrap">

                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="m3 7 9 6 9-6"/>
                                </svg>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="student-input @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                    placeholder="contoh@email.com"
                                >

                            </div>

                            @error('email')
                                <span class="student-error">{{ $message }}</span>
                            @enderror

                        </div>

                        {{-- ALAMAT --}}
                        <div class="student-field full">

                            <label for="alamat">Alamat Lengkap</label>

                            <div class="student-input-wrap student-textarea-wrap">

                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                    <circle cx="12" cy="10" r="2.5"/>
                                </svg>

                                <textarea
                                    name="alamat"
                                    id="alamat"
                                    rows="4"
                                    class="student-input @error('alamat') is-invalid @enderror"
                                    placeholder="Masukkan alamat lengkap mahasiswa..."
                                >{{ old('alamat') }}</textarea>

                            </div>

                            @error('alamat')
                                <span class="student-error">{{ $message }}</span>
                            @enderror

                        </div>

                    </div>

                    {{-- BUTTON --}}
                    <div class="student-actions">

                        <button type="submit" class="student-btn student-btn-save">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l7 7v9a2 2 0 0 1-2 2Z"/>
                                <path d="M17 21v-8H7v8M7 3v5h8"/>
                            </svg>

                            Simpan Mahasiswa

                        </button>

                        <a href="{{ route('mahasiswa.index') }}"
                           class="student-btn student-btn-back">

                            Kembali

                        </a>

                    </div>

                </form>

            </div>

            {{-- PETUNJUK --}}
            <aside class="student-guide">

                <div class="student-guide-icon">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3 2.5 8 12 13l9.5-5L12 3Z"/>
                        <path d="M5 10v5c0 2 3 4 7 4s7-2 7-4v-5"/>
                        <path d="M21.5 8v7"/>
                    </svg>

                </div>

                <div>
                    <h4>Petunjuk Pengisian</h4>

                    <p>
                        Perhatikan beberapa hal berikut sebelum menyimpan
                        data mahasiswa.
                    </p>

                    <div class="student-guide-list">

                        <div class="student-guide-item">
                            <span class="student-guide-number">01</span>
                            <div>
                                <strong>Identitas Mahasiswa</strong>
                                <span>Pastikan NIM dan nama diisi dengan benar.</span>
                            </div>
                        </div>

                        <div class="student-guide-item">
                            <span class="student-guide-number">02</span>
                            <div>
                                <strong>Informasi Akademik</strong>
                                <span>Masukkan program studi dan tahun angkatan.</span>
                            </div>
                        </div>

                        <div class="student-guide-item">
                            <span class="student-guide-number">03</span>
                            <div>
                                <strong>Informasi Kontak</strong>
                                <span>Masukkan alamat email yang valid.</span>
                            </div>
                        </div>

                        <div class="student-guide-item">
                            <span class="student-guide-number">04</span>
                            <div>
                                <strong>Periksa Kembali</strong>
                                <span>Pastikan data sudah benar sebelum disimpan.</span>
                            </div>
                        </div>

                    </div>

                    <div class="student-guide-note">
                        <strong>Catatan:</strong> Kolom bertanda bintang (*)
                        merupakan informasi wajib diisi pada formulir ini.
                    </div>

                </div>

            </aside>

        </div>

    </section>

</div>

@endsection
