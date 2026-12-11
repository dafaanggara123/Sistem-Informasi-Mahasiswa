
@extends('layouts.sim')

@section('title', 'Data Program Studi')

@section('content')

<style>
    .prodi-index {
        --navy: #202C39;
        --teal: #547C78;
        --bronze: #B77B61;
        --muted: #82909E;
        --border: #E8EBEF;

        display: grid;
        gap: 22px;
        color: var(--navy);
        padding-bottom: 20px;
    }

    /* HEADER */
    .prodi-index-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 28px 30px;
        border-radius: 15px;
        background: linear-gradient(125deg, #202C39, #30495B);
        box-shadow: 0 9px 25px rgba(32,44,57,.11);
        animation: prodiIndexFade .5s ease both;
    }

    .prodi-index-hero::before {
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

    .prodi-index-hero::after {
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

    .prodi-index-hero-content {
        position: relative;
        z-index: 1;
    }

    .prodi-index-eyebrow {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #C9D7D5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 11px;
    }

    .prodi-index-eyebrow::before {
        content: "";
        width: 23px;
        height: 2px;
        background: #C7A27D;
    }

    .prodi-index-hero h1 {
        color: #FFFFFF;
        font-size: 27px;
        font-weight: 750;
        letter-spacing: -.5px;
        margin: 0 0 8px;
    }

    .prodi-index-hero p {
        color: #C3D0DA;
        font-size: 12px;
        margin: 0;
    }

    .prodi-index-meta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 16px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 20px;
        background: rgba(255,255,255,.06);
        color: #D8E2E7;
        font-size: 10px;
    }

    .prodi-index-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #A8C8B6;
        box-shadow: 0 0 0 4px rgba(168,200,182,.12);
    }

    /* BUTTONS */
    .prodi-index-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        min-height: 38px;
        padding: 9px 13px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 750;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: all .22s ease;
    }

    .prodi-index-btn:hover {
        transform: translateY(-2px);
    }

    .prodi-index-btn svg {
        width: 14px;
        height: 14px;
    }

    .prodi-index-add {
        position: relative;
        z-index: 2;
        color: #202C39;
        background: linear-gradient(135deg, #E9D9C5, #C7A27D);
        box-shadow: 0 5px 14px rgba(0,0,0,.14);
    }

    .prodi-index-add:hover {
        color: #202C39;
        background: #F1E5D8;
        box-shadow: 0 8px 18px rgba(0,0,0,.17);
    }

    .prodi-index-search-btn {
        min-height: 43px;
        padding: 10px 19px;
        color: #FFFFFF;
        background: var(--navy);
        border-color: var(--navy);
    }

    .prodi-index-search-btn:hover {
        color: #FFFFFF;
        background: var(--teal);
        border-color: var(--teal);
    }

    .prodi-index-reset {
        min-height: 43px;
        padding: 10px 16px;
        color: #526176;
        background: #F1F4F6;
        border-color: #E5EAF0;
    }

    .prodi-index-reset:hover {
        color: var(--navy);
        background: #E5EBEF;
    }

    .prodi-index-detail {
        color: #526176;
        background: #F0F3F6;
        border-color: #E5EAF0;
    }

    .prodi-index-detail:hover {
        color: var(--navy);
        background: #E3EAF0;
    }

    .prodi-index-edit {
        color: #FFFFFF;
        background: var(--teal);
        border-color: var(--teal);
    }

    .prodi-index-edit:hover {
        color: #FFFFFF;
        background: #426B66;
    }

    .prodi-index-delete {
        color: #AD5350;
        background: #FFF3F1;
        border-color: #F2DEDB;
    }

    .prodi-index-delete:hover {
        color: #FFFFFF;
        background: #B85B57;
        border-color: #B85B57;
    }

    /* SUMMARY */
    .prodi-index-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .prodi-index-summary-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 19px 21px;
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(32,44,57,.035);
        transition: transform .22s ease, box-shadow .22s ease;
        animation: prodiIndexFade .65s ease both;
    }

    .prodi-index-summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(32,44,57,.07);
    }

    .prodi-index-summary-label {
        margin-bottom: 7px;
        color: var(--muted);
        font-size: 11px;
    }

    .prodi-index-summary-value {
        color: var(--navy);
        font-size: 25px;
        line-height: 1;
        font-weight: 800;
    }

    .prodi-index-summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        border-radius: 11px;
        background: #EAF1EF;
        color: var(--teal);
        font-size: 17px;
        font-weight: 800;
    }

    .prodi-index-summary-card:nth-child(2) .prodi-index-summary-icon {
        background: #F7EEE9;
        color: var(--bronze);
    }

    /* MAIN CARD */
    .prodi-index-card {
        padding: 24px;
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: 0 5px 18px rgba(32,44,57,.04);
        animation: prodiIndexFade .75s ease both;
    }

    .prodi-index-card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 22px;
    }

    .prodi-index-card-header h3 {
        color: var(--navy);
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .prodi-index-card-header p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .prodi-index-count {
        padding: 7px 11px;
        border-radius: 20px;
        background: #EAF1EF;
        color: var(--teal);
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* ALERT */
    .prodi-index-alert {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 12px 15px;
        margin-bottom: 19px;
        border-radius: 9px;
        background: #EDF5F0;
        border: 1px solid #D8E9DD;
        color: #426B52;
        font-size: 11px;
    }

    /* SEARCH */
    .prodi-index-search {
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

    .prodi-index-field {
        flex: 1 1 270px;
        min-width: 0;
    }

    .prodi-index-field label {
        display: block;
        margin-bottom: 8px;
        color: #526176;
        font-size: 11px;
        font-weight: 750;
    }

    .prodi-index-input-wrap {
        position: relative;
    }

    .prodi-index-input-wrap svg {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: #91A0AD;
        pointer-events: none;
    }

    .prodi-index-input {
        width: 100%;
        height: 43px;
        padding: 0 14px 0 39px;
        border: 1px solid #DDE4EA;
        border-radius: 8px;
        background: #FFFFFF;
        color: var(--navy);
        font-family: inherit;
        font-size: 12px;
        outline: none;
        transition: border-color .22s, box-shadow .22s;
    }

    .prodi-index-input::placeholder {
        color: #A3ADB7;
    }

    .prodi-index-input:focus {
        border-color: var(--teal);
        box-shadow: 0 0 0 3px rgba(84,124,120,.11);
    }

    .prodi-index-result {
        color: #82909E;
        font-size: 10px;
        margin: -7px 2px 16px;
    }

    .prodi-index-result strong {
        color: var(--teal);
    }

    /* TABLE */
    .prodi-index-table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 13px;
    }

    .prodi-index-table-heading h4 {
        color: var(--navy);
        font-size: 12px;
        font-weight: 750;
        margin: 0;
    }

    .prodi-index-table-heading span {
        color: #929EAA;
        font-size: 10px;
    }

    .prodi-index-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #EDF0F3;
        border-radius: 10px;
    }

    .prodi-index-table {
        width: 100%;
        min-width: 600px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .prodi-index-table thead th {
        padding: 15px 15px;
        background: #F2F5F6;
        color: #778596;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .7px;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
        border-bottom: 1px solid #E9EDF0;
    }

    .prodi-index-table tbody td {
        padding: 16px 15px;
        color: #607083;
        font-size: 11px;
        vertical-align: middle;
        border-bottom: 1px solid #EDF0F3;
    }

    .prodi-index-table tbody tr {
        transition: background .2s ease;
    }

    .prodi-index-table tbody tr:hover {
        background: #F7FAF9;
    }

    .prodi-index-table tbody tr:last-child td {
        border-bottom: none;
    }

    .prodi-index-number {
        color: #A2ADB8;
        font-weight: 700;
    }

    .prodi-index-code {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        padding: 7px 11px;
        border-radius: 6px;
        background: #EAF1EF;
        color: var(--teal);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
    }

    .prodi-index-name {
        color: var(--navy) !important;
        font-size: 12px !important;
        font-weight: 750;
    }

    .prodi-index-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 5px;
    }

    .prodi-index-actions form {
        margin: 0;
    }

    .prodi-index-actions .prodi-index-btn {
        min-height: 31px;
        padding: 7px 9px;
        font-size: 9px;
        border-radius: 6px;
    }

    /* EMPTY */
    .prodi-index-empty {
        padding: 40px 20px;
        text-align: center;
    }

    .prodi-index-empty-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 50px;
        height: 50px;
        margin: 0 auto 13px;
        border-radius: 13px;
        background: #EAF1EF;
        color: var(--teal);
        font-size: 19px;
        font-weight: 800;
    }

    .prodi-index-empty h4 {
        color: var(--navy);
        font-size: 13px;
        margin: 0 0 7px;
    }

    .prodi-index-empty p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .prodi-index-empty a {
        display: inline-block;
        margin-top: 13px;
        color: var(--teal);
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
    }

    /* PAGINATION */
    .prodi-index-pagination {
        display: flex;
        justify-content: flex-end;
        margin-top: 21px;
        overflow-x: auto;
    }

    .prodi-index-pagination svg {
        width: 16px;
        height: 16px;
    }

    /* ANIMATION */
    @keyframes prodiIndexFade {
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
        .prodi-index *,
        .prodi-index *::before,
        .prodi-index *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    /* RESPONSIVE */
    @media(max-width: 700px) {
        .prodi-index-hero {
            flex-direction: column;
            align-items: flex-start;
            padding: 22px;
        }

        .prodi-index-hero h1 {
            font-size: 23px;
        }

        .prodi-index-summary {
            grid-template-columns: 1fr;
        }

        .prodi-index-card {
            padding: 17px;
        }

        .prodi-index-card-header {
            flex-direction: column;
        }

        .prodi-index-search .prodi-index-field {
            flex-basis: 100%;
        }

        .prodi-index-pagination {
            justify-content: flex-start;
        }
    }
</style>

@php
    $keyword = request('search', '');
@endphp

<div class="prodi-index">

    {{-- HEADER --}}
    <header class="prodi-index-hero">

        <div class="prodi-index-hero-content">

            <div class="prodi-index-eyebrow">
                MASTER DATA AKADEMIK
            </div>

            <h1>Data Program Studi</h1>

            <p>
                Kelola dan pantau informasi program studi dalam satu sistem.
            </p>

            <div class="prodi-index-meta">
                <span class="prodi-index-dot"></span>
                Pengelolaan data akademik
            </div>

        </div>

        <a href="{{ route('prodi.create') }}"
           class="prodi-index-btn prodi-index-add">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2"
                 stroke-linecap="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>

            Tambah Program Studi

        </a>

    </header>

    {{-- SUMMARY --}}
    <div class="prodi-index-summary">

        <div class="prodi-index-summary-card">

            <div>
                <div class="prodi-index-summary-label">
                    Total Program Studi
                </div>

                <div class="prodi-index-summary-value">
                    {{ number_format($prodis->total()) }}
                </div>
            </div>

            <div class="prodi-index-summary-icon">P</div>

        </div>

        <div class="prodi-index-summary-card">

            <div>
                <div class="prodi-index-summary-label">
                    Data Ditampilkan
                </div>

                <div class="prodi-index-summary-value">
                    {{ number_format($prodis->count()) }}
                </div>
            </div>

            <div class="prodi-index-summary-icon">D</div>

        </div>

    </div>

    {{-- MAIN CARD --}}
    <section class="prodi-index-card">

        @if(session('success'))
            <div class="prodi-index-alert">

                <svg viewBox="0 0 24 24" width="16" height="16"
                     fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="m5 12 4 4L19 6"/>
                </svg>

                {{ session('success') }}

            </div>
        @endif

        <div class="prodi-index-card-header">

            <div>
                <h3>Direktori Program Studi</h3>

                <p>
                    Daftar kode dan nama program studi yang terdaftar.
                </p>
            </div>

            <span class="prodi-index-count">
                {{ number_format($prodis->total()) }} DATA TERDAFTAR
            </span>

        </div>

        {{-- SEARCH --}}
        <form method="GET"
              action="{{ route('prodi.index') }}"
              class="prodi-index-search">

            <div class="prodi-index-field">

                <label for="search">
                    Cari Program Studi
                </label>

                <div class="prodi-index-input-wrap">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>
                    </svg>

                    <input
                        type="search"
                        name="search"
                        id="search"
                        class="prodi-index-input"
                        value="{{ $keyword }}"
                        placeholder="Masukkan kode atau nama program studi..."
                    >

                </div>

            </div>

            <button type="submit"
                    class="prodi-index-btn prodi-index-search-btn">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2"
                     stroke-linecap="round">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-4-4"/>
                </svg>

                Cari

            </button>

            <a href="{{ route('prodi.index') }}"
               class="prodi-index-btn prodi-index-reset">
                Reset
            </a>

        </form>

        @if($keyword !== '')
            <div class="prodi-index-result">
                Hasil pencarian untuk
                <strong>"{{ $keyword }}"</strong>:
                {{ $prodis->total() }} program studi ditemukan.
            </div>
        @endif

        {{-- TABLE HEADER --}}
        <div class="prodi-index-table-heading">

            <h4>Daftar Program Studi</h4>

            <span>
                Menampilkan {{ $prodis->count() }}
                dari {{ $prodis->total() }} data
            </span>

        </div>

        {{-- TABLE --}}
        <div class="prodi-index-table-wrap">

            <table class="prodi-index-table">

                <thead>
                    <tr>
                        <th width="70">No.</th>
                        <th width="155">Kode Prodi</th>
                        <th>Nama Program Studi</th>
                        <th width="260">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($prodis as $index => $prodi)

                        <tr>

                            <td class="prodi-index-number">
                                {{ $prodis->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="prodi-index-code">
                                    {{ $prodi->kode }}
                                </span>
                            </td>

                            <td class="prodi-index-name">
                                {{ $prodi->nama }}
                            </td>

                            <td>

                                <div class="prodi-index-actions">

                                    <a href="{{ route('prodi.show', $prodi->id) }}"
                                       class="prodi-index-btn prodi-index-detail">
                                        Detail
                                    </a>

                                    <a href="{{ route('prodi.edit', $prodi->id) }}"
                                       class="prodi-index-btn prodi-index-edit">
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
                                                class="prodi-index-btn prodi-index-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4">

                                <div class="prodi-index-empty">

                                    <div class="prodi-index-empty-icon">
                                        P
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

                                    @if($keyword !== '')
                                        <a href="{{ route('prodi.index') }}">
                                            Tampilkan Semua Data
                                        </a>
                                    @endif

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="prodi-index-pagination">
            {{ $prodis->appends(request()->query())->links() }}
        </div>

    </section>

</div>

@endsection
