
@extends('layouts.sim')

@section('title', 'Data Mahasiswa')

@section('content')

<style>
    .student-index {
        --navy: #202C39;
        --navy-light: #30495B;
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
    .student-index-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 27px 30px;
        border-radius: 15px;
        background: linear-gradient(125deg, #202C39, #30495B);
        box-shadow: 0 9px 25px rgba(32,44,57,.11);
        animation: indexFade .5s ease both;
    }

    .student-index-hero::before {
        content: "";
        position: absolute;
        z-index: -1;
        width: 210px;
        height: 210px;
        right: 110px;
        top: -130px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        box-shadow:
            0 0 0 28px rgba(255,255,255,.035),
            0 0 0 58px rgba(255,255,255,.025);
    }

    .student-index-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 150px;
        height: 150px;
        right: -55px;
        bottom: -90px;
        border-radius: 50%;
        background: rgba(183,123,97,.22);
        filter: blur(8px);
    }

    .student-index-hero-content {
        position: relative;
        z-index: 1;
    }

    .student-index-eyebrow {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #C9D7D5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 11px;
    }

    .student-index-eyebrow::before {
        content: "";
        width: 23px;
        height: 2px;
        background: #C7A27D;
    }

    .student-index-hero h1 {
        color: #FFFFFF;
        font-size: 27px;
        font-weight: 750;
        letter-spacing: -.5px;
        margin: 0 0 8px;
    }

    .student-index-hero p {
        color: #C3D0DA;
        font-size: 12px;
        margin: 0;
    }

    .student-index-meta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 15px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 20px;
        color: #D8E2E7;
        background: rgba(255,255,255,.06);
        font-size: 10px;
    }

    .student-index-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #A8C8B6;
        box-shadow: 0 0 0 4px rgba(168,200,182,.12);
    }

    /* BUTTON */
    .student-index-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 9px 13px;
        border: 1px solid transparent;
        border-radius: 8px;
        text-decoration: none;
        font-family: inherit;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
        cursor: pointer;
        transition: all .22s ease;
    }

    .student-index-btn:hover {
        transform: translateY(-2px);
    }

    .student-index-btn svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    .student-index-add {
        position: relative;
        z-index: 2;
        color: #202C39;
        background: linear-gradient(135deg, #E9D9C5, #C7A27D);
        box-shadow: 0 5px 14px rgba(0,0,0,.14);
    }

    .student-index-add:hover {
        color: #202C39;
        background: #F1E5D8;
        box-shadow: 0 8px 18px rgba(0,0,0,.18);
    }

    .student-index-search-btn {
        color: #FFFFFF;
        background: var(--navy);
        border-color: var(--navy);
        min-height: 43px;
        padding: 10px 19px;
    }

    .student-index-search-btn:hover {
        color: #FFFFFF;
        background: var(--teal);
        border-color: var(--teal);
    }

    .student-index-reset {
        color: #526176;
        background: #F1F4F6;
        border-color: #E5EAF0;
        min-height: 43px;
        padding: 10px 16px;
    }

    .student-index-reset:hover {
        color: var(--navy);
        background: #E5EBEF;
    }

    .student-index-detail {
        color: #526176;
        background: #F0F3F6;
        border-color: #E5EAF0;
    }

    .student-index-detail:hover {
        color: var(--navy);
        background: #E3EAF0;
    }

    .student-index-edit {
        color: #FFFFFF;
        background: var(--teal);
        border-color: var(--teal);
    }

    .student-index-edit:hover {
        color: #FFFFFF;
        background: #426B66;
    }

    .student-index-delete {
        color: #AD5350;
        background: #FFF3F1;
        border-color: #F2DEDB;
    }

    .student-index-delete:hover {
        color: #FFFFFF;
        background: #B85B57;
        border-color: #B85B57;
    }

    /* SUMMARY */
    .student-index-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
        animation: indexFade .6s ease both;
    }

    .student-index-summary-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 18px 20px;
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(32,44,57,.035);
        transition: transform .22s, box-shadow .22s;
    }

    .student-index-summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(32,44,57,.07);
    }

    .student-index-summary-label {
        color: var(--muted);
        font-size: 11px;
        margin-bottom: 7px;
    }

    .student-index-summary-value {
        color: var(--navy);
        font-size: 25px;
        font-weight: 800;
        line-height: 1;
    }

    .student-index-summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 11px;
        background: #EAF1EF;
        color: var(--teal);
        font-size: 17px;
        font-weight: 800;
    }

    /* MAIN CARD */
    .student-index-card {
        padding: 24px;
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: 0 5px 18px rgba(32,44,57,.04);
        animation: indexFade .7s ease both;
    }

    .student-index-card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 22px;
    }

    .student-index-card-header h3 {
        color: var(--navy);
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .student-index-card-header p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .student-index-count {
        padding: 7px 11px;
        background: #EAF1EF;
        color: var(--teal);
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* ALERT */
    .student-index-alert {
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
    .student-index-search {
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

    .student-index-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
    }

    .student-index-field.search-field {
        flex: 2 1 250px;
    }

    .student-index-field.prodi-field {
        flex: 1 1 190px;
    }

    .student-index-field label {
        color: #526176;
        font-size: 11px;
        font-weight: 750;
    }

    .student-index-input-wrap {
        position: relative;
    }

    .student-index-input-wrap svg {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: #91A0AD;
        pointer-events: none;
    }

    .student-index-input {
        width: 100%;
        height: 43px;
        padding: 0 13px;
        border: 1px solid #DDE4EA;
        border-radius: 8px;
        background: #FFFFFF;
        color: var(--navy);
        outline: none;
        font-family: inherit;
        font-size: 12px;
        transition: border-color .22s, box-shadow .22s;
    }

    .student-index-input.with-icon {
        padding-left: 39px;
    }

    .student-index-input::placeholder {
        color: #A3ADB7;
    }

    .student-index-input:focus {
        border-color: var(--teal);
        box-shadow: 0 0 0 3px rgba(84,124,120,.11);
    }

    .student-index-result {
        color: #82909E;
        font-size: 10px;
        margin: -7px 2px 16px;
    }

    .student-index-result strong {
        color: var(--teal);
    }

    /* TABLE */
    .student-index-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 13px;
    }

    .student-index-table-header h4 {
        color: var(--navy);
        font-size: 12px;
        font-weight: 750;
        margin: 0;
    }

    .student-index-table-header span {
        color: #929EAA;
        font-size: 10px;
    }

    .student-index-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #EDF0F3;
        border-radius: 10px;
    }

    .student-index-table {
        width: 100%;
        min-width: 850px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .student-index-table thead th {
        padding: 15px 14px;
        background: #F2F5F6;
        color: #778596;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #E9EDF0;
    }

    .student-index-table tbody td {
        padding: 16px 14px;
        color: #607083;
        font-size: 11px;
        vertical-align: middle;
        border-bottom: 1px solid #EDF0F3;
    }

    .student-index-table tbody tr {
        transition: background .2s ease;
    }

    .student-index-table tbody tr:hover {
        background: #F7FAF9;
    }

    .student-index-table tbody tr:last-child td {
        border-bottom: none;
    }

    .student-index-number {
        color: #A2ADB8;
        font-weight: 700;
    }

    .student-index-nim {
        display: inline-flex;
        padding: 6px 9px;
        border-radius: 6px;
        background: #EEF2F6;
        color: #526A83;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .student-index-name {
        color: var(--navy) !important;
        font-size: 11px !important;
        font-weight: 750;
    }

    .student-index-prodi {
        display: inline-flex;
        padding: 6px 9px;
        border-radius: 6px;
        background: #EAF1EF;
        color: var(--teal);
        font-size: 10px;
        font-weight: 750;
    }

    .student-index-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 5px;
    }

    .student-index-actions form {
        margin: 0;
    }

    .student-index-actions .student-index-btn {
        min-height: 31px;
        padding: 7px 9px;
        font-size: 9px;
        border-radius: 6px;
    }

    /* EMPTY STATE */
    .student-index-empty {
        padding: 38px 20px;
        text-align: center;
    }

    .student-index-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        margin: 0 auto 13px;
        border-radius: 13px;
        background: #EAF1EF;
        color: var(--teal);
        font-size: 20px;
    }

    .student-index-empty h4 {
        margin: 0 0 7px;
        color: var(--navy);
        font-size: 13px;
    }

    .student-index-empty p {
        margin: 0;
        color: var(--muted);
        font-size: 11px;
    }

    .student-index-empty a {
        display: inline-block;
        margin-top: 13px;
        color: var(--teal);
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
    }

    /* PAGINATION */
    .student-index-pagination {
        display: flex;
        justify-content: flex-end;
        margin-top: 21px;
        overflow-x: auto;
    }

    .student-index-pagination svg {
        width: 16px;
        height: 16px;
    }

    /* ANIMATION */
    @keyframes indexFade {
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
        .student-index *,
        .student-index *::before,
        .student-index *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    /* RESPONSIVE */
    @media(max-width: 700px) {
        .student-index-hero {
            flex-direction: column;
            align-items: flex-start;
            padding: 22px;
        }

        .student-index-hero h1 {
            font-size: 23px;
        }

        .student-index-summary {
            grid-template-columns: 1fr;
        }

        .student-index-card {
            padding: 17px;
        }

        .student-index-card-header {
            flex-direction: column;
        }

        .student-index-field.search-field,
        .student-index-field.prodi-field {
            flex-basis: 100%;
        }

        .student-index-pagination {
            justify-content: flex-start;
        }
    }
</style>

@php
    $currentSearch = $search ?? request('search', '');
    $currentProdi = $prodiFilter ?? request('prodi', '');
@endphp

<div class="student-index">

    {{-- HEADER --}}
    <header class="student-index-hero">

        <div class="student-index-hero-content">

            <div class="student-index-eyebrow">
                MASTER DATA AKADEMIK
            </div>

            <h1>Data Mahasiswa</h1>

            <p>
                Kelola dan pantau informasi mahasiswa dalam satu sistem.
            </p>

            <div class="student-index-meta">
                <span class="student-index-dot"></span>
                Pengelolaan data mahasiswa
            </div>

        </div>

        <a href="{{ route('mahasiswa.create') }}"
           class="student-index-btn student-index-add">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2"
                 stroke-linecap="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>

            Tambah Mahasiswa

        </a>

    </header>

    {{-- SUMMARY --}}
    <div class="student-index-summary">

        <div class="student-index-summary-card">

            <div>
                <div class="student-index-summary-label">
                    Total Mahasiswa
                </div>

                <div class="student-index-summary-value">
                    {{ number_format($mahasiswas->total()) }}
                </div>
            </div>

            <div class="student-index-summary-icon">M</div>

        </div>

        <div class="student-index-summary-card">

            <div>
                <div class="student-index-summary-label">
                    Hasil Data Ditampilkan
                </div>

                <div class="student-index-summary-value">
                    {{ number_format($mahasiswas->count()) }}
                </div>
            </div>

            <div class="student-index-summary-icon">D</div>

        </div>

    </div>

    {{-- DATA CARD --}}
    <section class="student-index-card">

        @if(session('success'))
            <div class="student-index-alert">

                <svg viewBox="0 0 24 24" width="16" height="16"
                     fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round">
                    <path d="m5 12 4 4L19 6"/>
                </svg>

                {{ session('success') }}

            </div>
        @endif

        <div class="student-index-card-header">

            <div>
                <h3>Direktori Mahasiswa</h3>

                <p>
                    Daftar informasi mahasiswa yang terdaftar dalam sistem.
                </p>
            </div>

            <span class="student-index-count">
                {{ number_format($mahasiswas->total()) }} DATA
            </span>

        </div>

        {{-- SEARCH AND FILTER --}}
        <form method="GET"
              action="{{ route('mahasiswa.index') }}"
              class="student-index-search">

            <div class="student-index-field search-field">

                <label for="search">Cari Mahasiswa</label>

                <div class="student-index-input-wrap">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>
                    </svg>

                    <input
                        type="search"
                        name="search"
                        id="search"
                        class="student-index-input with-icon"
                        value="{{ $currentSearch }}"
                        placeholder="Masukkan NIM, nama, atau email..."
                    >

                </div>

            </div>

            <div class="student-index-field prodi-field">

                <label for="prodi">Filter Program Studi</label>

                <select
                    name="prodi"
                    id="prodi"
                    class="student-index-input"
                >

                    <option value="">Semua Program Studi</option>

                    @foreach($prodiOptions as $option)

                        <option
                            value="{{ $option }}"
                            {{ $currentProdi === $option ? 'selected' : '' }}
                        >
                            {{ $option }}
                        </option>

                    @endforeach

                </select>

            </div>

            <button type="submit"
                    class="student-index-btn student-index-search-btn">

                Cari

            </button>

            <a href="{{ route('mahasiswa.index') }}"
               class="student-index-btn student-index-reset">

                Reset

            </a>

        </form>

        {{-- SEARCH RESULT --}}
        @if($currentSearch !== '' || $currentProdi !== '')

            <div class="student-index-result">

                Menampilkan
                <strong>{{ $mahasiswas->total() }} data mahasiswa</strong>.

                @if($currentSearch !== '')
                    Pencarian: "{{ $currentSearch }}".
                @endif

                @if($currentProdi !== '')
                    Program Studi: {{ $currentProdi }}.
                @endif

            </div>

        @endif

        {{-- TABLE HEADER --}}
        <div class="student-index-table-header">

            <h4>Daftar Mahasiswa</h4>

            <span>
                Menampilkan {{ $mahasiswas->count() }}
                dari {{ $mahasiswas->total() }} data
            </span>

        </div>

        {{-- TABLE --}}
        <div class="student-index-table-wrap">

            <table class="student-index-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Program Studi</th>
                        <th>Angkatan</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($mahasiswas as $index => $mahasiswa)

                        <tr>

                            <td class="student-index-number">
                                {{ $mahasiswas->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="student-index-nim">
                                    {{ $mahasiswa->nim }}
                                </span>
                            </td>

                            <td class="student-index-name">
                                {{ $mahasiswa->nama }}
                            </td>

                            <td>
                                <span class="student-index-prodi">
                                    {{ $mahasiswa->prodi ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $mahasiswa->angkatan ?? '-' }}
                            </td>

                            <td>
                                {{ $mahasiswa->email ?? '-' }}
                            </td>

                            <td>

                                <div class="student-index-actions">

                                    <a href="{{ route('mahasiswa.show', $mahasiswa->id) }}"
                                       class="student-index-btn student-index-detail">
                                        Detail
                                    </a>

                                    <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}"
                                       class="student-index-btn student-index-edit">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('mahasiswa.destroy', $mahasiswa->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="student-index-btn student-index-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">

                                <div class="student-index-empty">

                                    <div class="student-index-empty-icon">
                                        M
                                    </div>

                                    <h4>
                                        @if($currentSearch !== '' || $currentProdi !== '')
                                            Data Mahasiswa Tidak Ditemukan
                                        @else
                                            Belum Ada Data Mahasiswa
                                        @endif
                                    </h4>

                                    <p>
                                        @if($currentSearch !== '' || $currentProdi !== '')
                                            Coba gunakan kata kunci atau filter lainnya.
                                        @else
                                            Silakan tambahkan data mahasiswa terlebih dahulu.
                                        @endif
                                    </p>

                                    @if($currentSearch !== '' || $currentProdi !== '')
                                        <a href="{{ route('mahasiswa.index') }}">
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
        <div class="student-index-pagination">
            {{ $mahasiswas->appends(request()->query())->links() }}
        </div>

    </section>

</div>

@endsection
