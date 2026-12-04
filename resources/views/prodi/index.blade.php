
@extends('layouts.sim')

@section('title', 'Data Program Studi')

@section('content')

<style>
    .prodi-page {
        --navy: #202C39;
        --navy-light: #30495B;
        --teal: #547C78;
        --teal-light: #EAF1EF;
        --bronze: #B77B61;
        --muted: #82909E;
        --border: #E8EBEF;

        color: var(--navy);
        display: grid;
        gap: 23px;
        padding-bottom: 18px;
    }

    /* HEADER */
    .prodi-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 28px 30px;
        border-radius: 15px;
        background: linear-gradient(120deg, #202C39, #30495B);
        box-shadow: 0 9px 25px rgba(32,44,57,.12);
        animation: prodiFade .55s ease both;
    }

    .prodi-hero::before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        right: 180px;
        top: -155px;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,.12);
        box-shadow:
            0 0 0 28px rgba(255,255,255,.035),
            0 0 0 58px rgba(255,255,255,.025);
        pointer-events: none;
    }

    .prodi-hero::after {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        right: -65px;
        bottom: -95px;
        border-radius: 50%;
        background: rgba(183,123,97,.20);
        filter: blur(8px);
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-eyebrow {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #C5D4D2;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 12px;
    }

    .hero-eyebrow span {
        width: 23px;
        height: 2px;
        background: #C49B79;
    }

    .prodi-hero h1 {
        color: #FFFFFF;
        font-size: 28px;
        font-weight: 750;
        letter-spacing: -.6px;
        margin: 0 0 9px;
    }

    .prodi-hero p {
        color: #C0CDD7;
        font-size: 12px;
        margin: 0;
    }

    .hero-meta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 17px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 20px;
        color: #D8E2E7;
        font-size: 10px;
        background: rgba(255,255,255,.06);
    }

    .hero-meta-dot {
        width: 6px;
        height: 6px;
        background: #A8C8B6;
        border-radius: 50%;
    }

    /* BUTTONS */
    .prodi-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        min-height: 39px;
        padding: 10px 14px;
        border: 1px solid transparent;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        transition:
            transform .22s ease,
            background .22s ease,
            box-shadow .22s ease,
            border-color .22s ease;
    }

    .prodi-btn:hover {
        transform: translateY(-2px);
    }

    .prodi-btn-primary {
        position: relative;
        z-index: 2;
        color: #202C39;
        background: linear-gradient(135deg, #E9D9C5, #C7A27D);
        box-shadow: 0 5px 14px rgba(0,0,0,.14);
    }

    .prodi-btn-primary:hover {
        color: #202C39;
        background: #F0E3D4;
        box-shadow: 0 8px 18px rgba(0,0,0,.18);
    }

    .prodi-btn-search {
        color: #FFFFFF;
        background: var(--navy);
        border-color: var(--navy);
        padding-left: 19px;
        padding-right: 19px;
    }

    .prodi-btn-search:hover {
        background: var(--teal);
        border-color: var(--teal);
    }

    .prodi-btn-reset {
        color: #586879;
        background: #F1F4F6;
        border-color: #E7EBEF;
    }

    .prodi-btn-reset:hover {
        color: var(--navy);
        background: #E6EBEF;
    }

    .prodi-btn-detail {
        color: #52667C;
        background: #F0F3F6;
        border-color: #E7EBF0;
    }

    .prodi-btn-detail:hover {
        color: var(--navy);
        background: #E4EAF0;
    }

    .prodi-btn-edit {
        color: #FFFFFF;
        background: var(--teal);
        border-color: var(--teal);
    }

    .prodi-btn-edit:hover {
        background: #426B66;
        border-color: #426B66;
        color: #FFFFFF;
    }

    .prodi-btn-delete {
        color: #A94F4F;
        background: #FFF4F2;
        border-color: #F4DFDC;
    }

    .prodi-btn-delete:hover {
        color: #FFFFFF;
        background: #B85B57;
        border-color: #B85B57;
    }

    .prodi-btn svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    /* ALERT */
    .prodi-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 15px;
        margin-bottom: 20px;
        border-radius: 9px;
        background: #EDF5F0;
        border: 1px solid #D8E9DD;
        color: #426B52;
        font-size: 12px;
    }

    /* MAIN CARD */
    .prodi-card {
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 5px 18px rgba(32,44,57,.045);
        animation: prodiFade .7s ease both;
    }

    .prodi-section-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 22px;
    }

    .prodi-section-header h3 {
        margin: 0 0 7px;
        font-size: 16px;
        color: var(--navy);
        font-weight: 750;
    }

    .prodi-section-header p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
    }

    .prodi-count {
        padding: 8px 12px;
        border-radius: 20px;
        background: var(--teal-light);
        color: var(--teal);
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    /* SEARCH FORM */
    .prodi-search {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 11px;
        padding: 17px;
        margin-bottom: 23px;
        background: #F7F9FA;
        border: 1px solid #EDF0F2;
        border-radius: 11px;
    }

    .search-field {
        flex: 1 1 270px;
        min-width: 0;
    }

    .search-field label {
        display: block;
        color: #526176;
        font-size: 11px;
        font-weight: 750;
        margin-bottom: 9px;
    }

    .search-input-wrap {
        position: relative;
    }

    .search-input-wrap svg {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        width: 17px;
        height: 17px;
        color: #8A98A7;
        pointer-events: none;
    }

    .search-field input {
        width: 100%;
        height: 43px;
        padding: 0 14px 0 40px;
        border: 1px solid #DDE4E9;
        border-radius: 8px;
        outline: none;
        background: #FFFFFF;
        color: var(--navy);
        font-size: 12px;
        font-family: inherit;
        transition: border-color .2s, box-shadow .2s;
    }

    .search-field input::placeholder {
        color: #A1ABB6;
    }

    .search-field input:focus {
        border-color: var(--teal);
        box-shadow: 0 0 0 3px rgba(84,124,120,.11);
    }

    .search-note {
        margin: 15px 2px 0;
        color: #82909E;
        font-size: 11px;
    }

    .search-note strong {
        color: var(--teal);
    }

    /* TABLE */
    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 13px;
    }

    .table-header h4 {
        color: var(--navy);
        font-size: 12px;
        font-weight: 750;
        margin: 0;
    }

    .table-header span {
        color: #929EAA;
        font-size: 10px;
    }

    .prodi-table-wrapper {
        overflow-x: auto;
        border: 1px solid #EDF0F3;
        border-radius: 10px;
    }

    .prodi-table {
        width: 100%;
        min-width: 600px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .prodi-table thead th {
        padding: 15px 16px;
        background: #F3F6F7;
        color: #778596;
        text-align: left;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .8px;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 1px solid #E9EDF0;
    }

    .prodi-table tbody td {
        padding: 17px 16px;
        color: #607083;
        font-size: 11px;
        border-bottom: 1px solid #EDF0F3;
        vertical-align: middle;
    }

    .prodi-table tbody tr {
        transition: background .2s ease;
    }

    .prodi-table tbody tr:hover {
        background: #F8FAF9;
    }

    .prodi-table tbody tr:last-child td {
        border-bottom: none;
    }

    .table-number {
        color: #A2ADB8;
        font-weight: 700;
    }

    .prodi-code-badge {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-width: 38px;
        padding: 7px 11px;
        border-radius: 6px;
        background: #EAF1EF;
        color: #547C78;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .prodi-name-cell {
        color: var(--navy) !important;
        font-size: 12px !important;
        font-weight: 750;
    }

    .prodi-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .prodi-actions .prodi-btn {
        min-height: 32px;
        padding: 7px 10px;
        font-size: 10px;
        border-radius: 6px;
    }

    .prodi-actions form {
        margin: 0;
    }

    /* EMPTY STATE */
    .prodi-empty {
        padding: 45px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 55px;
        height: 55px;
        margin: 0 auto 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #EDF3F1;
        border-radius: 16px;
        color: var(--teal);
    }

    .empty-icon svg {
        width: 25px;
        height: 25px;
    }

    .prodi-empty h4 {
        color: var(--navy);
        font-size: 14px;
        margin: 0 0 7px;
    }

    .prodi-empty p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    /* PAGINATION */
    .prodi-pagination {
        display: flex;
        justify-content: flex-end;
        margin-top: 22px;
    }

    .prodi-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .prodi-pagination svg {
        width: 16px;
        height: 16px;
    }

    /* ANIMATION */
    @keyframes prodiFade {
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
        .prodi-page *,
        .prodi-page *::before,
        .prodi-page *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    /* RESPONSIVE */
    @media(max-width: 650px) {
        .prodi-hero {
            flex-direction: column;
            align-items: flex-start;
            padding: 23px;
        }

        .prodi-hero h1 {
            font-size: 24px;
        }

        .prodi-card {
            padding: 17px;
        }

        .prodi-search {
            padding: 13px;
        }

        .prodi-search .search-field {
            flex-basis: 100%;
        }

        .prodi-section-header {
            flex-direction: column;
        }

        .prodi-pagination {
            justify-content: flex-start;
            overflow-x: auto;
        }
    }
</style>

@php
    $keyword = request('search', '');
@endphp

<div class="prodi-page">

    {{-- HEADER --}}
    <header class="prodi-hero">

        <div class="hero-content">

            <div class="hero-eyebrow">
                <span></span>
                MASTER DATA AKADEMIK
            </div>

            <h1>Data Program Studi</h1>

            <p>
                Kelola dan pantau informasi program studi
                dalam Sistem Informasi Mahasiswa.
            </p>

            <div class="hero-meta">
                <span class="hero-meta-dot"></span>
                Pengelolaan data akademik
            </div>

        </div>

        <a href="{{ route('prodi.create') }}"
           class="prodi-btn prodi-btn-primary">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2"
                 stroke-linecap="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>

            Tambah Program Studi

        </a>

    </header>

    {{-- MAIN CARD --}}
    <section class="prodi-card">

        @if(session('success'))
            <div class="prodi-alert">

                <svg viewBox="0 0 24 24" width="17" height="17"
                     fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5"/>
                </svg>

                {{ session('success') }}

            </div>
        @endif

        <div class="prodi-section-header">

            <div>
                <h3>Direktori Program Studi</h3>

                <p>
                    Daftar program studi yang terdaftar dalam sistem.
                </p>
            </div>

            <span class="prodi-count">
                {{ number_format($prodis->total()) }} DATA TERDAFTAR
            </span>

        </div>

        {{-- SEARCH --}}
        <form method="GET"
              action="{{ route('prodi.index') }}"
              class="prodi-search">

            <div class="search-field">

                <label for="search">
                    Cari Program Studi
                </label>

                <div class="search-input-wrap">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>
                    </svg>

                    <input
                        type="search"
                        name="search"
                        id="search"
                        value="{{ $keyword }}"
                        placeholder="Masukkan kode atau nama program studi..."
                    >

                </div>

            </div>

            <button type="submit"
                    class="prodi-btn prodi-btn-search">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2"
                     stroke-linecap="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-4-4"/>
                </svg>

                Cari

            </button>

            <a href="{{ route('prodi.index') }}"
               class="prodi-btn prodi-btn-reset">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                    <path d="M3 3v5h5"/>
                </svg>

                Reset

            </a>

        </form>

        @if($keyword !== '')
            <div class="search-note">
                Hasil pencarian untuk
                <strong>"{{ $keyword }}"</strong>:
                {{ $prodis->total() }} program studi ditemukan.
            </div>
        @endif

        {{-- TABLE HEADER --}}
        <div class="table-header">
            <h4>Daftar Program Studi</h4>

            <span>
                Menampilkan {{ $prodis->count() }}
                dari {{ $prodis->total() }} data
            </span>
        </div>

        {{-- TABLE --}}
        <div class="prodi-table-wrapper">

            <table class="prodi-table">

                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th width="155">Kode Prodi</th>
                        <th>Nama Program Studi</th>
                        <th width="250">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($prodis as $index => $prodi)

                        <tr>

                            <td class="table-number">
                                {{ $prodis->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="prodi-code-badge">
                                    {{ $prodi->kode }}
                                </span>
                            </td>

                            <td class="prodi-name-cell">
                                {{ $prodi->nama }}
                            </td>

                            <td>

                                <div class="prodi-actions">

                                    <a href="{{ route('prodi.show', $prodi->id) }}"
                                       class="prodi-btn prodi-btn-detail">

                                        Detail

                                    </a>

                                    <a href="{{ route('prodi.edit', $prodi->id) }}"
                                       class="prodi-btn prodi-btn-edit">

                                        Edit

                                    </a>

                                    <form
                                        action="{{ route('prodi.destroy', $prodi->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus program studi ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="prodi-btn prodi-btn-delete">

                                            Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4">

                                <div class="prodi-empty">

                                    <div class="empty-icon">

                                        <svg viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.6"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">
                                            <path d="M3 7h18v13H3z"/>
                                            <path d="M3 7l3-4h12l3 4"/>
                                            <path d="M8 12h8"/>
                                        </svg>

                                    </div>

                                    <h4>
                                        @if($keyword !== '')
                                            Program Studi Tidak Ditemukan
                                        @else
                                            Belum Ada Data Program Studi
                                        @endif
                                    </h4>

                                    <p>
                                        @if($keyword !== '')
                                            Coba gunakan kata kunci yang berbeda.
                                        @else
                                            Silakan tambahkan program studi terlebih dahulu.
                                        @endif
                                    </p>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="prodi-pagination">
            {{ $prodis->links() }}
        </div>

    </section>

</div>

@endsection
