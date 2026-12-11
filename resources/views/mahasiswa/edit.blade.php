
@extends('layouts.sim')

@section('title', 'Edit Mahasiswa')

@section('content')

<style>
    .student-edit {
        --navy: #202C39;
        --teal: #547C78;
        --bronze: #B77B61;
        --muted: #82909E;
        --border: #E8EBEF;

        display: grid;
        gap: 23px;
        color: var(--navy);
        padding-bottom: 20px;
    }

    /* HEADER */
    .student-edit-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: 28px 30px;
        border-radius: 15px;
        background: linear-gradient(125deg, #202C39, #30495B);
        box-shadow: 0 9px 25px rgba(32,44,57,.11);
        animation: studentEditFade .55s ease both;
    }

    .student-edit-hero::before {
        content: "";
        position: absolute;
        z-index: -1;
        width: 210px;
        height: 210px;
        right: 100px;
        top: -125px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        box-shadow:
            0 0 0 28px rgba(255,255,255,.035),
            0 0 0 58px rgba(255,255,255,.025);
    }

    .student-edit-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 150px;
        height: 150px;
        right: -55px;
        bottom: -90px;
        background: rgba(183,123,97,.21);
        border-radius: 50%;
        filter: blur(8px);
    }

    .student-edit-eyebrow {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #C9D7D5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 11px;
    }

    .student-edit-eyebrow::before {
        content: "";
        width: 23px;
        height: 2px;
        background: #C7A27D;
    }

    .student-edit-hero h1 {
        position: relative;
        z-index: 1;
        color: #FFFFFF;
        font-size: 27px;
        font-weight: 750;
        letter-spacing: -.5px;
        margin: 0 0 8px;
    }

    .student-edit-hero p {
        position: relative;
        z-index: 1;
        color: #C3D0DA;
        font-size: 12px;
        margin: 0;
    }

    .student-edit-meta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 16px;
        padding: 7px 12px;
        background: rgba(255,255,255,.06);
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 20px;
        color: #D8E2E7;
        font-size: 10px;
    }

    .student-edit-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #C7A27D;
        box-shadow: 0 0 0 4px rgba(199,162,125,.13);
    }

    /* MAIN CARD */
    .student-edit-card {
        padding: 26px;
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: 0 5px 18px rgba(32,44,57,.045);
        animation: studentEditFade .7s ease both;
    }

    .student-edit-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding-bottom: 21px;
        margin-bottom: 23px;
        border-bottom: 1px solid #EDF0F3;
    }

    .student-edit-card-header h3 {
        color: var(--navy);
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .student-edit-card-header p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .student-edit-badge {
        padding: 7px 11px;
        background: #F7EEE9;
        color: var(--bronze);
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .5px;
        white-space: nowrap;
    }

    /* IDENTITY */
    .student-edit-identity {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 15px 17px;
        margin-bottom: 23px;
        background: linear-gradient(115deg, #F5F9F7, #FBFCFC);
        border: 1px solid #E8EEEB;
        border-radius: 10px;
    }

    .student-edit-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        border-radius: 12px;
        background: linear-gradient(145deg, #547C78, #315F67);
        color: #FFFFFF;
        font-size: 18px;
        font-weight: 800;
    }

    .student-edit-identity span {
        display: block;
        color: #82909E;
        font-size: 10px;
        margin-bottom: 4px;
    }

    .student-edit-identity strong {
        color: var(--navy);
        font-size: 13px;
        font-weight: 750;
    }

    .student-edit-identity small {
        display: block;
        color: var(--teal);
        font-size: 10px;
        margin-top: 4px;
    }

    /* CONTENT */
    .student-edit-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 230px;
        align-items: start;
        gap: 24px;
    }

    .student-edit-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 16px;
    }

    .student-edit-field {
        display: flex;
        flex-direction: column;
        min-width: 0;
        gap: 8px;
    }

    .student-edit-field.full {
        grid-column: 1 / -1;
    }

    .student-edit-field label {
        color: #526176;
        font-size: 11px;
        font-weight: 750;
    }

    .student-edit-field label span {
        color: #B85B57;
    }

    .student-edit-input-wrap {
        position: relative;
    }

    .student-edit-input-wrap svg {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        width: 17px;
        height: 17px;
        color: #91A0AD;
        pointer-events: none;
    }

    .student-edit-textarea-wrap svg {
        top: 15px;
        transform: none;
    }

    .student-edit-input {
        width: 100%;
        height: 45px;
        padding: 0 14px 0 41px;
        border: 1px solid #DDE4EA;
        border-radius: 8px;
        background: #FBFCFD;
        color: var(--navy);
        font-family: inherit;
        font-size: 12px;
        outline: none;
        transition: border-color .22s, box-shadow .22s, background .22s;
    }

    .student-edit-input:focus {
        border-color: var(--teal);
        background: #FFFFFF;
        box-shadow: 0 0 0 3px rgba(84,124,120,.11);
    }

    .student-edit-input::placeholder {
        color: #A3ADB7;
    }

    .student-edit-input.is-invalid {
        border-color: #D66A65;
        background: #FFF9F8;
    }

    textarea.student-edit-input {
        height: 105px;
        padding: 13px 14px 13px 41px;
        resize: vertical;
        line-height: 1.6;
    }

    .student-edit-help {
        color: #9AA5B1;
        font-size: 10px;
        line-height: 1.5;
    }

    .student-edit-error {
        color: #B44F4B;
        font-size: 10px;
    }

    /* GUIDE PANEL */
    .student-edit-guide {
        padding: 19px;
        background: linear-gradient(150deg, #F7FAF9, #F3F6F7);
        border: 1px solid #E7ECEE;
        border-radius: 11px;
    }

    .student-edit-guide-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        margin-bottom: 15px;
        border-radius: 11px;
        background: #EAF1EF;
        color: var(--teal);
        font-size: 18px;
        font-weight: 800;
    }

    .student-edit-guide h4 {
        color: var(--navy);
        font-size: 13px;
        font-weight: 750;
        margin: 0 0 8px;
    }

    .student-edit-guide > p {
        color: #82909E;
        font-size: 10px;
        line-height: 1.7;
        margin: 0 0 17px;
    }

    .student-edit-guide-item {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-top: 14px;
    }

    .student-edit-guide-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 23px;
        height: 23px;
        flex-shrink: 0;
        border-radius: 7px;
        background: #FFFFFF;
        border: 1px solid #E3EAE7;
        color: var(--teal);
        font-size: 9px;
        font-weight: 800;
    }

    .student-edit-guide-item strong {
        display: block;
        color: #526176;
        font-size: 10px;
        margin-bottom: 4px;
    }

    .student-edit-guide-item span {
        display: block;
        color: #929EAA;
        font-size: 9px;
        line-height: 1.5;
    }

    .student-edit-note {
        margin-top: 17px;
        padding: 11px;
        border: 1px solid #E8EBEF;
        background: #FFFFFF;
        border-radius: 8px;
        color: #718096;
        font-size: 9px;
        line-height: 1.6;
    }

    /* ACTION */
    .student-edit-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 25px;
        padding-top: 21px;
        border-top: 1px solid #EDF0F3;
    }

    .student-edit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 11px 18px;
        border: 1px solid transparent;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        font-family: inherit;
        font-size: 11px;
        font-weight: 750;
        transition: all .22s ease;
    }

    .student-edit-btn:hover {
        transform: translateY(-2px);
    }

    .student-edit-btn svg {
        width: 15px;
        height: 15px;
    }

    .student-edit-btn-save {
        color: #FFFFFF;
        background: var(--navy);
        box-shadow: 0 4px 12px rgba(32,44,57,.13);
    }

    .student-edit-btn-save:hover {
        color: #FFFFFF;
        background: var(--teal);
        box-shadow: 0 7px 17px rgba(84,124,120,.18);
    }

    .student-edit-btn-back {
        color: #526176;
        background: #F1F4F6;
        border-color: #E5EAF0;
    }

    .student-edit-btn-back:hover {
        color: var(--navy);
        background: #E5EBEF;
    }

    /* ANIMATION */
    @keyframes studentEditFade {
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
        .student-edit *,
        .student-edit *::before,
        .student-edit *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    /* RESPONSIVE */
    @media(max-width: 850px) {
        .student-edit-layout {
            grid-template-columns: 1fr;
        }

        .student-edit-guide {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 0 14px;
        }

        .student-edit-guide-icon {
            grid-row: span 2;
        }
    }

    @media(max-width: 580px) {
        .student-edit-hero {
            padding: 22px;
        }

        .student-edit-hero h1 {
            font-size: 23px;
        }

        .student-edit-card {
            padding: 18px;
        }

        .student-edit-card-header {
            flex-direction: column;
        }

        .student-edit-fields {
            grid-template-columns: 1fr;
        }

        .student-edit-field.full {
            grid-column: auto;
        }

        .student-edit-actions .student-edit-btn {
            flex: 1;
        }
    }
</style>

<div class="student-edit">

    {{-- HEADER --}}
    <header class="student-edit-hero">

        <div class="student-edit-eyebrow">
            MASTER DATA AKADEMIK
        </div>

        <h1>Edit Data Mahasiswa</h1>

        <p>
            Perbarui informasi identitas dan data akademik mahasiswa.
        </p>

        <div class="student-edit-meta">
            <span class="student-edit-dot"></span>
            Formulir perubahan data
        </div>

    </header>

    {{-- FORM CARD --}}
    <section class="student-edit-card">

        <div class="student-edit-card-header">

            <div>
                <h3>Formulir Edit Mahasiswa</h3>

                <p>
                    Periksa kembali informasi sebelum menyimpan perubahan.
                </p>
            </div>

            <span class="student-edit-badge">
                MODE EDIT
            </span>

        </div>

        {{-- IDENTITAS MAHASISWA --}}
        <div class="student-edit-identity">

            <div class="student-edit-avatar">
                {{ strtoupper(substr($mahasiswa->nama, 0, 1)) }}
            </div>

            <div>
                <span>Data yang sedang diperbarui</span>

                <strong>{{ $mahasiswa->nama }}</strong>

                <small>{{ $mahasiswa->nim }}</small>
            </div>

        </div>

        <div class="student-edit-layout">

            {{-- FORM INPUT --}}
            <div>

                <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="student-edit-fields">

                        {{-- NIM --}}
                        <div class="student-edit-field">

                            <label for="nim">
                                Nomor Induk Mahasiswa <span>*</span>
                            </label>

                            <div class="student-edit-input-wrap">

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
                                    class="student-edit-input @error('nim') is-invalid @enderror"
                                    value="{{ old('nim', $mahasiswa->nim) }}"
                                    placeholder="Masukkan NIM"
                                    required
                                >

                            </div>

                            @error('nim')
                                <span class="student-edit-error">{{ $message }}</span>
                            @enderror

                            <span class="student-edit-help">
                                Pastikan NIM sesuai identitas mahasiswa.
                            </span>

                        </div>

                        {{-- NAMA --}}
                        <div class="student-edit-field">

                            <label for="nama">
                                Nama Mahasiswa <span>*</span>
                            </label>

                            <div class="student-edit-input-wrap">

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
                                    class="student-edit-input @error('nama') is-invalid @enderror"
                                    value="{{ old('nama', $mahasiswa->nama) }}"
                                    placeholder="Nama lengkap mahasiswa"
                                    required
                                >

                            </div>

                            @error('nama')
                                <span class="student-edit-error">{{ $message }}</span>
                            @enderror

                        </div>

                        {{-- PRODI --}}
                        <div class="student-edit-field">

                            <label for="prodi">Program Studi</label>

                            <div class="student-edit-input-wrap">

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
                                    class="student-edit-input @error('prodi') is-invalid @enderror"
                                    value="{{ old('prodi', $mahasiswa->prodi) }}"
                                    placeholder="Program Studi"
                                >

                            </div>

                            @error('prodi')
                                <span class="student-edit-error">{{ $message }}</span>
                            @enderror

                        </div>

                        {{-- ANGKATAN --}}
                        <div class="student-edit-field">

                            <label for="angkatan">Tahun Angkatan</label>

                            <div class="student-edit-input-wrap">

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
                                    class="student-edit-input @error('angkatan') is-invalid @enderror"
                                    value="{{ old('angkatan', $mahasiswa->angkatan) }}"
                                    placeholder="Contoh: 2023"
                                >

                            </div>

                            @error('angkatan')
                                <span class="student-edit-error">{{ $message }}</span>
                            @enderror

                        </div>

                        {{-- EMAIL --}}
                        <div class="student-edit-field full">

                            <label for="email">Alamat Email</label>

                            <div class="student-edit-input-wrap">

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
                                    class="student-edit-input @error('email') is-invalid @enderror"
                                    value="{{ old('email', $mahasiswa->email) }}"
                                    placeholder="contoh@email.com"
                                >

                            </div>

                            @error('email')
                                <span class="student-edit-error">{{ $message }}</span>
                            @enderror

                        </div>

                        {{-- ALAMAT --}}
                        <div class="student-edit-field full">

                            <label for="alamat">Alamat Lengkap</label>

                            <div class="student-edit-input-wrap student-edit-textarea-wrap">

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
                                    class="student-edit-input @error('alamat') is-invalid @enderror"
                                    placeholder="Masukkan alamat lengkap mahasiswa..."
                                >{{ old('alamat', $mahasiswa->alamat) }}</textarea>

                            </div>

                            @error('alamat')
                                <span class="student-edit-error">{{ $message }}</span>
                            @enderror

                        </div>

                    </div>

                    {{-- ACTION --}}
                    <div class="student-edit-actions">

                        <button type="submit"
                                class="student-edit-btn student-edit-btn-save">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l7 7v9a2 2 0 0 1-2 2Z"/>
                                <path d="M17 21v-8H7v8M7 3v5h8"/>
                            </svg>

                            Simpan Perubahan

                        </button>

                        <a href="{{ route('mahasiswa.index') }}"
                           class="student-edit-btn student-edit-btn-back">

                            Kembali ke Daftar

                        </a>

                    </div>

                </form>

            </div>

            {{-- PETUNJUK --}}
            <aside class="student-edit-guide">

                <div class="student-edit-guide-icon">✎</div>

                <div>
                    <h4>Panduan Perubahan Data</h4>

                    <p>
                        Perhatikan beberapa hal berikut saat memperbarui
                        informasi mahasiswa.
                    </p>

                    <div class="student-edit-guide-item">
                        <span class="student-edit-guide-number">01</span>
                        <div>
                            <strong>Identitas</strong>
                            <span>Periksa NIM dan nama mahasiswa.</span>
                        </div>
                    </div>

                    <div class="student-edit-guide-item">
                        <span class="student-edit-guide-number">02</span>
                        <div>
                            <strong>Informasi Akademik</strong>
                            <span>Pastikan Prodi dan angkatan sesuai.</span>
                        </div>
                    </div>

                    <div class="student-edit-guide-item">
                        <span class="student-edit-guide-number">03</span>
                        <div>
                            <strong>Informasi Kontak</strong>
                            <span>Periksa email dan alamat mahasiswa.</span>
                        </div>
                    </div>

                    <div class="student-edit-guide-item">
                        <span class="student-edit-guide-number">04</span>
                        <div>
                            <strong>Simpan Perubahan</strong>
                            <span>Pastikan seluruh informasi telah benar.</span>
                        </div>
                    </div>

                    <div class="student-edit-note">
                        Perubahan akan disimpan setelah tombol
                        <strong>Simpan Perubahan</strong> ditekan.
                    </div>
                </div>

            </aside>

        </div>

    </section>

</div>

@endsection
