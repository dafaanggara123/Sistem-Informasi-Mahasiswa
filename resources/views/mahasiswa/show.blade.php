
@extends('layouts.sim')

@section('title', 'Detail Mahasiswa')

@section('content')

<style>
    .student-detail {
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
    .detail-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        padding: 28px 30px;
        border-radius: 15px;
        background: linear-gradient(125deg, #202C39, #30495B);
        box-shadow: 0 9px 25px rgba(32,44,57,.11);
        animation: detailFade .55s ease both;
    }

    .detail-hero::before {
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

    .detail-hero::after {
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

    .detail-eyebrow {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #C9D7D5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 11px;
    }

    .detail-eyebrow::before {
        content: "";
        width: 23px;
        height: 2px;
        background: #C7A27D;
    }

    .detail-hero h1 {
        position: relative;
        z-index: 1;
        color: #FFFFFF;
        font-size: 27px;
        font-weight: 750;
        letter-spacing: -.5px;
        margin: 0 0 8px;
    }

    .detail-hero p {
        position: relative;
        z-index: 1;
        color: #C3D0DA;
        font-size: 12px;
        margin: 0;
    }

    .detail-meta {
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

    .detail-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #A8C8B6;
        box-shadow: 0 0 0 4px rgba(168,200,182,.12);
    }

    /* MAIN CARD */
    .detail-card {
        padding: 26px;
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: 0 5px 18px rgba(32,44,57,.045);
        animation: detailFade .7s ease both;
    }

    .detail-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding-bottom: 21px;
        margin-bottom: 23px;
        border-bottom: 1px solid #EDF0F3;
    }

    .detail-card-header h3 {
        color: var(--navy);
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .detail-card-header p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .detail-badge {
        padding: 7px 11px;
        background: #EAF1EF;
        color: var(--teal);
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .5px;
        white-space: nowrap;
    }

    /* STUDENT IDENTITY */
    .detail-identity {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 18px;
        margin-bottom: 21px;
        border: 1px solid #E8EEEB;
        border-radius: 11px;
        background: linear-gradient(115deg, #F5F9F7, #FBFCFC);
    }

    .detail-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 57px;
        height: 57px;
        flex-shrink: 0;
        border-radius: 15px;
        background: linear-gradient(145deg, #547C78, #315F67);
        color: #FFFFFF;
        font-size: 22px;
        font-weight: 800;
        box-shadow: 0 5px 13px rgba(84,124,120,.2);
    }

    .detail-identity-info {
        min-width: 0;
    }

    .detail-identity-info span {
        display: block;
        color: #82909E;
        font-size: 10px;
        margin-bottom: 5px;
    }

    .detail-identity-info h2 {
        color: var(--navy);
        font-size: 19px;
        font-weight: 750;
        margin: 0 0 5px;
        overflow-wrap: anywhere;
    }

    .detail-identity-info p {
        color: var(--teal);
        font-size: 11px;
        font-weight: 700;
        margin: 0;
    }

    /* INFORMATION GRID */
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .detail-item {
        min-width: 0;
        padding: 18px;
        background: #FAFBFC;
        border: 1px solid #EBEFF2;
        border-radius: 10px;
        transition: transform .22s ease, box-shadow .22s ease;
    }

    .detail-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 18px rgba(32,44,57,.06);
    }

    .detail-item.full {
        grid-column: 1 / -1;
    }

    .detail-label {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #82909E;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .detail-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border-radius: 8px;
        background: #EAF1EF;
        color: var(--teal);
        font-size: 12px;
        font-weight: 800;
    }

    .detail-item:nth-child(2) .detail-icon {
        background: #F7EEE9;
        color: var(--bronze);
    }

    .detail-item:nth-child(3) .detail-icon {
        background: #EAF0F7;
        color: #315F91;
    }

    .detail-item:nth-child(4) .detail-icon {
        background: #F1F0E9;
        color: #8A8764;
    }

    .detail-item:nth-child(5) .detail-icon {
        background: #EDF0F6;
        color: #647A9A;
    }

    .detail-item:nth-child(6) .detail-icon {
        background: #F7EEE9;
        color: var(--bronze);
    }

    .detail-value {
        color: var(--navy);
        font-size: 13px;
        font-weight: 700;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .detail-nim {
        display: inline-flex;
        padding: 7px 11px;
        background: #EAF1EF;
        color: var(--teal);
        border-radius: 6px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .4px;
    }

    .detail-empty {
        color: #A1ABB6;
        font-size: 12px;
        font-weight: 500;
        font-style: italic;
    }

    /* NOTE */
    .detail-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 16px;
        margin-top: 21px;
        border: 1px solid #EBEFF2;
        border-radius: 9px;
        background: #F6F8F9;
    }

    .detail-note-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 25px;
        height: 25px;
        flex-shrink: 0;
        background: #EAF1EF;
        color: var(--teal);
        border-radius: 50%;
        font-size: 12px;
        font-weight: 800;
    }

    .detail-note p {
        color: #718096;
        font-size: 10px;
        line-height: 1.7;
        margin: 0;
    }

    /* ACTION BUTTONS */
    .detail-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 24px;
        padding-top: 21px;
        border-top: 1px solid #EDF0F3;
    }

    .detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 41px;
        padding: 10px 17px;
        border: 1px solid transparent;
        border-radius: 8px;
        text-decoration: none;
        font-family: inherit;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
        transition: all .22s ease;
    }

    .detail-btn:hover {
        transform: translateY(-2px);
    }

    .detail-btn svg {
        width: 15px;
        height: 15px;
    }

    .detail-btn-edit {
        color: #FFFFFF;
        background: var(--navy);
        box-shadow: 0 4px 12px rgba(32,44,57,.13);
    }

    .detail-btn-edit:hover {
        color: #FFFFFF;
        background: var(--teal);
        box-shadow: 0 7px 17px rgba(84,124,120,.18);
    }

    .detail-btn-back {
        color: #526176;
        background: #F1F4F6;
        border-color: #E5EAF0;
    }

    .detail-btn-back:hover {
        color: var(--navy);
        background: #E5EBEF;
    }

    /* ANIMATION */
    @keyframes detailFade {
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
        .student-detail *,
        .student-detail *::before,
        .student-detail *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    /* RESPONSIVE */
    @media(max-width: 600px) {
        .detail-hero {
            padding: 22px;
        }

        .detail-hero h1 {
            font-size: 23px;
        }

        .detail-card {
            padding: 18px;
        }

        .detail-card-header {
            flex-direction: column;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-item.full {
            grid-column: auto;
        }

        .detail-identity {
            padding: 14px;
        }

        .detail-identity-info h2 {
            font-size: 16px;
        }

        .detail-actions .detail-btn {
            flex: 1;
        }
    }
</style>

<div class="student-detail">

    {{-- HEADER --}}
    <header class="detail-hero">

        <div class="detail-eyebrow">
            MASTER DATA AKADEMIK
        </div>

        <h1>Detail Mahasiswa</h1>

        <p>
            Informasi lengkap identitas dan data akademik mahasiswa.
        </p>

        <div class="detail-meta">
            <span class="detail-dot"></span>
            Informasi mahasiswa terdaftar
        </div>

    </header>

    {{-- DETAIL CARD --}}
    <section class="detail-card">

        <div class="detail-card-header">

            <div>
                <h3>Informasi Identitas Mahasiswa</h3>

                <p>
                    Rincian informasi mahasiswa yang tersimpan dalam sistem.
                </p>
            </div>

            <span class="detail-badge">
                DETAIL DATA
            </span>

        </div>

        {{-- IDENTITAS UTAMA --}}
        <div class="detail-identity">

            <div class="detail-avatar">
                {{ strtoupper(substr($mahasiswa->nama, 0, 1)) }}
            </div>

            <div class="detail-identity-info">

                <span>Nama Mahasiswa</span>

                <h2>{{ $mahasiswa->nama }}</h2>

                <p>{{ $mahasiswa->nim }}</p>

            </div>

        </div>

        {{-- INFORMASI MAHASISWA --}}
        <div class="detail-grid">

            {{-- NIM --}}
            <div class="detail-item">

                <div class="detail-label">
                    <span class="detail-icon">N</span>
                    Nomor Induk Mahasiswa
                </div>

                <div class="detail-value">
                    <span class="detail-nim">
                        {{ $mahasiswa->nim }}
                    </span>
                </div>

            </div>

            {{-- NAMA --}}
            <div class="detail-item">

                <div class="detail-label">
                    <span class="detail-icon">M</span>
                    Nama Mahasiswa
                </div>

                <div class="detail-value">
                    {{ $mahasiswa->nama }}
                </div>

            </div>

            {{-- PRODI --}}
            <div class="detail-item">

                <div class="detail-label">
                    <span class="detail-icon">P</span>
                    Program Studi
                </div>

                <div class="detail-value">
                    {{ $mahasiswa->prodi ?: '-' }}
                </div>

            </div>

            {{-- ANGKATAN --}}
            <div class="detail-item">

                <div class="detail-label">
                    <span class="detail-icon">A</span>
                    Tahun Angkatan
                </div>

                <div class="detail-value">
                    {{ $mahasiswa->angkatan ?: '-' }}
                </div>

            </div>

            {{-- EMAIL --}}
            <div class="detail-item">

                <div class="detail-label">
                    <span class="detail-icon">@</span>
                    Alamat Email
                </div>

                <div class="detail-value">
                    {{ $mahasiswa->email ?: '-' }}
                </div>

            </div>

            {{-- ALAMAT --}}
            <div class="detail-item">

                <div class="detail-label">
                    <span class="detail-icon">T</span>
                    Alamat
                </div>

                <div class="detail-value">
                    {{ $mahasiswa->alamat ?: '-' }}
                </div>

            </div>

        </div>

        {{-- INFORMASI --}}
        <div class="detail-note">

            <span class="detail-note-icon">i</span>

            <p>
                Informasi mahasiswa ditampilkan berdasarkan data yang
                tersimpan pada database Sistem Informasi Mahasiswa.
                Perubahan informasi dapat dilakukan melalui menu Edit Data.
            </p>

        </div>

        {{-- ACTION BUTTONS --}}
        <div class="detail-actions">

            <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}"
               class="detail-btn detail-btn-edit">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M12 20h9"/>
                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L9 17l-4 1 1-4Z"/>
                </svg>

                Edit Data Mahasiswa

            </a>

            <a href="{{ route('mahasiswa.index') }}"
               class="detail-btn detail-btn-back">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round">
                    <path d="m15 18-6-6 6-6"/>
                    <path d="M9 12h12"/>
                </svg>

                Kembali ke Daftar

            </a>

        </div>

    </section>

</div>

@endsection
