
@extends('layouts.sim')

@section('title', 'Detail Program Studi')

@section('content')

<style>
    .prodi-detail {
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
        overflow: hidden;
        padding: 28px 30px;
        border-radius: 15px;
        background: linear-gradient(125deg, #202C39, #30495B);
        box-shadow: 0 9px 25px rgba(32,44,57,.12);
        animation: detailFade .5s ease both;
    }

    .detail-hero::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        top: -110px;
        right: 75px;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%;
        box-shadow: 0 0 0 25px rgba(255,255,255,.035),
                    0 0 0 52px rgba(255,255,255,.025);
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

    .detail-eyebrow span {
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
        margin: 0 0 8px;
    }

    .detail-hero p {
        position: relative;
        z-index: 1;
        color: #C3D0DA;
        font-size: 12px;
        margin: 0;
    }

    .detail-breadcrumb {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 17px;
        color: #BFCBD3;
        font-size: 10px;
    }

    .detail-breadcrumb a {
        color: #E8D9C6;
        text-decoration: none;
    }

    .detail-breadcrumb a:hover {
        color: #FFFFFF;
    }

    /* MAIN CARD */
    .detail-card {
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 28px;
        box-shadow: 0 5px 18px rgba(32,44,57,.045);
        animation: detailFade .65s ease both;
    }

    .detail-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding-bottom: 22px;
        margin-bottom: 24px;
        border-bottom: 1px solid #EDF0F3;
    }

    .detail-card-header h3 {
        margin: 0 0 6px;
        font-size: 16px;
        font-weight: 750;
        color: var(--navy);
    }

    .detail-card-header p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .detail-label {
        padding: 7px 12px;
        border-radius: 20px;
        background: #EAF1EF;
        color: var(--teal);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .6px;
        white-space: nowrap;
    }

    /* DATA */
    .detail-content {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .detail-item {
        padding: 20px;
        border: 1px solid #EBEFF2;
        background: #FAFBFC;
        border-radius: 11px;
        transition: transform .2s, box-shadow .2s;
    }

    .detail-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 17px rgba(32,44,57,.06);
    }

    .detail-item.full {
        grid-column: 1 / -1;
    }

    .detail-item-label {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #82909E;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
        margin-bottom: 13px;
    }

    .detail-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #EAF1EF;
        color: var(--teal);
        font-size: 13px;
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

    .detail-item-value {
        color: var(--navy);
        font-size: 17px;
        font-weight: 750;
        line-height: 1.5;
        word-break: break-word;
    }

    .detail-code {
        display: inline-flex;
        align-items: center;
        padding: 8px 14px;
        border-radius: 7px;
        background: #EAF1EF;
        color: var(--teal);
        font-size: 14px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .detail-date {
        color: #647386;
        font-size: 13px;
        font-weight: 600;
    }

    /* INFORMATION */
    .detail-note {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 17px;
        margin-top: 22px;
        background: #F6F8F9;
        border: 1px solid #EBEFF2;
        border-radius: 9px;
    }

    .detail-note-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 25px;
        height: 25px;
        background: #EAF1EF;
        color: var(--teal);
        border-radius: 50%;
        font-weight: 800;
        font-size: 12px;
    }

    .detail-note p {
        margin: 0;
        color: #718096;
        font-size: 11px;
        line-height: 1.7;
    }

    /* BUTTON */
    .detail-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 25px;
        padding-top: 22px;
        border-top: 1px solid #EDF0F3;
    }

    .detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        min-height: 41px;
        border-radius: 8px;
        text-decoration: none;
        border: 1px solid transparent;
        font-family: inherit;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
        transition: all .22s ease;
    }

    .detail-btn:hover {
        transform: translateY(-2px);
    }

    .detail-btn-edit {
        background: var(--navy);
        color: #FFFFFF;
        box-shadow: 0 4px 12px rgba(32,44,57,.13);
    }

    .detail-btn-edit:hover {
        color: #FFFFFF;
        background: var(--teal);
    }

    .detail-btn-back {
        background: #F1F4F6;
        color: #526176;
        border-color: #E6EAEE;
    }

    .detail-btn-back:hover {
        background: #E6EBEF;
        color: var(--navy);
    }

    .detail-btn svg {
        width: 15px;
        height: 15px;
    }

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
        .prodi-detail *,
        .prodi-detail *::before,
        .prodi-detail *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    @media(max-width: 600px) {
        .detail-hero {
            padding: 23px;
        }

        .detail-hero h1 {
            font-size: 23px;
        }

        .detail-card {
            padding: 18px;
        }

        .detail-content {
            grid-template-columns: 1fr;
        }

        .detail-item.full {
            grid-column: auto;
        }

        .detail-actions .detail-btn {
            flex: 1;
        }
    }
</style>

<div class="prodi-detail">

    {{-- HEADER --}}
    <header class="detail-hero">

        <div class="detail-eyebrow">
            <span></span>
            MASTER DATA AKADEMIK
        </div>

        <h1>Detail Program Studi</h1>

        <p>
            Informasi lengkap mengenai program studi yang terdaftar.
        </p>

        <div class="detail-breadcrumb">
            <a href="{{ route('prodi.index') }}">Program Studi</a>
            <span>/</span>
            <span>Detail</span>
        </div>

    </header>

    {{-- DETAIL CARD --}}
    <section class="detail-card">

        <div class="detail-card-header">

            <div>
                <h3>Informasi Program Studi</h3>

                <p>
                    Data identitas dan informasi program studi.
                </p>
            </div>

            <span class="detail-label">
                DETAIL DATA
            </span>

        </div>

        <div class="detail-content">

            {{-- KODE PRODI --}}
            <div class="detail-item">

                <div class="detail-item-label">
                    <span class="detail-icon">K</span>
                    Kode Program Studi
                </div>

                <div class="detail-item-value">
                    <span class="detail-code">
                        {{ $prodi->kode }}
                    </span>
                </div>

            </div>

            {{-- NAMA PRODI --}}
            <div class="detail-item">

                <div class="detail-item-label">
                    <span class="detail-icon">N</span>
                    Nama Program Studi
                </div>

                <div class="detail-item-value">
                    {{ $prodi->nama }}
                </div>

            </div>

            {{-- TANGGAL --}}
            <div class="detail-item full">

                <div class="detail-item-label">
                    <span class="detail-icon">T</span>
                    Dibuat Pada
                </div>

                <div class="detail-item-value detail-date">
                    {{ $prodi->created_at
                        ? $prodi->created_at->format('d F Y, H:i')
                        : '-' }}
                </div>

            </div>

        </div>

        {{-- INFORMATION --}}
        <div class="detail-note">

            <div class="detail-note-icon">i</div>

            <p>
                Informasi program studi ini merupakan data yang tersimpan
                dalam Sistem Informasi Mahasiswa. Pastikan data selalu
                diperbarui apabila terdapat perubahan.
            </p>

        </div>

        {{-- ACTION --}}
        <div class="detail-actions">

            <a href="{{ route('prodi.edit', $prodi->id) }}"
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

                Edit Program Studi

            </a>

            <a href="{{ route('prodi.index') }}"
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
