
@extends('layouts.sim')

@section('title', 'Edit Program Studi')

@section('content')

<style>
    .prodi-edit-page {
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
    .edit-hero {
        position: relative;
        overflow: hidden;
        padding: 28px 30px;
        border-radius: 15px;
        background: linear-gradient(125deg, #202C39, #30495B);
        box-shadow: 0 9px 25px rgba(32,44,57,.12);
        animation: editFade .55s ease both;
    }

    .edit-hero::after {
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

    .edit-eyebrow {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #C9D7D5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 11px;
    }

    .edit-eyebrow span {
        width: 23px;
        height: 2px;
        background: #C7A27D;
    }

    .edit-hero h1 {
        position: relative;
        z-index: 1;
        margin: 0 0 8px;
        color: #FFFFFF;
        font-size: 27px;
        font-weight: 750;
    }

    .edit-hero p {
        position: relative;
        z-index: 1;
        margin: 0;
        color: #C3D0DA;
        font-size: 12px;
    }

    .edit-breadcrumb {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #BFCBD3;
        font-size: 10px;
        margin-top: 17px;
    }

    .edit-breadcrumb a {
        color: #E8D9C6;
        text-decoration: none;
    }

    .edit-breadcrumb a:hover {
        color: #FFFFFF;
    }

    /* FORM CARD */
    .edit-card {
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 28px;
        box-shadow: 0 5px 18px rgba(32,44,57,.045);
        animation: editFade .65s ease both;
    }

    .edit-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        padding-bottom: 23px;
        margin-bottom: 24px;
        border-bottom: 1px solid #EDF0F3;
    }

    .edit-card-header h3 {
        margin: 0 0 7px;
        font-size: 16px;
        font-weight: 750;
        color: var(--navy);
    }

    .edit-card-header p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .edit-label {
        padding: 7px 12px;
        border-radius: 20px;
        background: #F6EEE9;
        color: var(--bronze);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .6px;
        white-space: nowrap;
    }

    /* FORM FIELDS */
    .edit-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 21px;
    }

    .edit-form-group {
        display: flex;
        flex-direction: column;
        gap: 9px;
    }

    .edit-form-group.full {
        grid-column: 1 / -1;
    }

    .edit-form-group label {
        color: #526176;
        font-size: 11px;
        font-weight: 750;
    }

    .edit-form-group label span {
        color: #B85B57;
    }

    .edit-input-wrap {
        position: relative;
    }

    .edit-input-wrap svg {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 17px;
        height: 17px;
        color: #8A98A7;
        pointer-events: none;
    }

    .edit-input-wrap input {
        width: 100%;
        height: 47px;
        padding: 0 15px 0 43px;
        border: 1px solid #DDE4EA;
        border-radius: 8px;
        background: #FBFCFD;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        color: var(--navy);
        transition: border-color .2s, box-shadow .2s, background .2s;
    }

    .edit-input-wrap input:focus {
        border-color: var(--teal);
        background: #FFFFFF;
        box-shadow: 0 0 0 3px rgba(84,124,120,.11);
    }

    .edit-input-wrap input::placeholder {
        color: #A4AFBA;
    }

    .edit-input-wrap input.is-invalid {
        border-color: #D66A65;
        background: #FFF9F8;
    }

    .edit-help {
        color: #9AA5B1;
        font-size: 10px;
        line-height: 1.5;
    }

    .edit-error {
        color: #B44F4B;
        font-size: 11px;
        margin-top: -3px;
    }

    /* NOTE */
    .edit-note {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 17px;
        margin-top: 25px;
        border: 1px solid #E7ECEE;
        border-radius: 9px;
        background: #F7F9FA;
    }

    .edit-note-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 26px;
        height: 26px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #EAF1EF;
        color: var(--teal);
        font-size: 12px;
        font-weight: 800;
    }

    .edit-note strong {
        display: block;
        color: var(--navy);
        font-size: 11px;
        margin-bottom: 5px;
    }

    .edit-note p {
        color: #82909E;
        font-size: 10px;
        line-height: 1.7;
        margin: 0;
    }

    /* BUTTON */
    .edit-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 26px;
        padding-top: 22px;
        border-top: 1px solid #EDF0F3;
    }

    .edit-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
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

    .edit-btn:hover {
        transform: translateY(-2px);
    }

    .edit-btn-save {
        color: #FFFFFF;
        background: var(--navy);
        box-shadow: 0 4px 12px rgba(32,44,57,.12);
    }

    .edit-btn-save:hover {
        color: #FFFFFF;
        background: var(--teal);
    }

    .edit-btn-back {
        color: #526176;
        background: #F1F4F6;
        border-color: #E5EAF0;
    }

    .edit-btn-back:hover {
        color: var(--navy);
        background: #E6EBEF;
    }

    .edit-btn svg {
        width: 15px;
        height: 15px;
    }

    @keyframes editFade {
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
        .prodi-edit-page *,
        .prodi-edit-page *::before,
        .prodi-edit-page *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    @media(max-width: 650px) {
        .edit-hero {
            padding: 23px;
        }

        .edit-hero h1 {
            font-size: 23px;
        }

        .edit-card {
            padding: 19px;
        }

        .edit-card-header {
            flex-direction: column;
        }

        .edit-form-grid {
            grid-template-columns: 1fr;
        }

        .edit-form-group.full {
            grid-column: auto;
        }

        .edit-actions .edit-btn {
            flex: 1;
        }
    }
</style>

<div class="prodi-edit-page">

    {{-- HEADER --}}
    <header class="edit-hero">

        <div class="edit-eyebrow">
            <span></span>
            MASTER DATA AKADEMIK
        </div>

        <h1>Edit Program Studi</h1>

        <p>
            Perbarui identitas dan informasi program studi.
        </p>

        <div class="edit-breadcrumb">
            <a href="{{ route('prodi.index') }}">Program Studi</a>
            <span>/</span>
            <a href="{{ route('prodi.show', $prodi->id) }}">Detail</a>
            <span>/</span>
            <span>Edit</span>
        </div>

    </header>

    {{-- FORM CARD --}}
    <section class="edit-card">

        <div class="edit-card-header">

            <div>
                <h3>Formulir Perubahan Data</h3>

                <p>
                    Pastikan informasi yang dimasukkan sudah benar.
                </p>
            </div>

            <span class="edit-label">
                MODE EDIT
            </span>

        </div>

        <form action="{{ route('prodi.update', $prodi->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="edit-form-grid">

                {{-- KODE PRODI --}}
                <div class="edit-form-group">

                    <label for="kode">
                        Kode Program Studi <span>*</span>
                    </label>

                    <div class="edit-input-wrap">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="16" rx="3"/>
                            <path d="M8 9h8M8 13h5"/>
                        </svg>

                        <input
                            type="text"
                            id="kode"
                            name="kode"
                            value="{{ old('kode', $prodi->kode) }}"
                            placeholder="Contoh: TI"
                            maxlength="20"
                            class="{{ $errors->has('kode') ? 'is-invalid' : '' }}"
                            required
                        >

                    </div>

                    <span class="edit-help">
                        Maksimal 20 karakter dan tidak boleh sama dengan kode Prodi lain.
                    </span>

                    @error('kode')
                        <div class="edit-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- NAMA PRODI --}}
                <div class="edit-form-group">

                    <label for="nama">
                        Nama Program Studi <span>*</span>
                    </label>

                    <div class="edit-input-wrap">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M4 19.5V4.5A1.5 1.5 0 0 1 5.5 3H20v18H5.5A1.5 1.5 0 0 1 4 19.5Z"/>
                            <path d="M4 16h16M8 7h8M8 11h6"/>
                        </svg>

                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama', $prodi->nama) }}"
                            placeholder="Contoh: Teknik Informatika"
                            maxlength="255"
                            class="{{ $errors->has('nama') ? 'is-invalid' : '' }}"
                            required
                        >

                    </div>

                    <span class="edit-help">
                        Masukkan nama lengkap program studi.
                    </span>

                    @error('nama')
                        <div class="edit-error">{{ $message }}</div>
                    @enderror

                </div>

            </div>

            {{-- NOTE --}}
            <div class="edit-note">

                <div class="edit-note-icon">i</div>

                <div>
                    <strong>Perhatian</strong>

                    <p>
                        Perubahan data akan disimpan ke dalam database
                        setelah tombol Simpan Perubahan ditekan.
                        Pastikan kode dan nama program studi sudah sesuai.
                    </p>
                </div>

            </div>

            {{-- ACTION --}}
            <div class="edit-actions">

                <button type="submit"
                        class="edit-btn edit-btn-save">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l7 7v9a2 2 0 0 1-2 2Z"/>
                        <path d="M17 21v-8H7v8M7 3v5h8"/>
                    </svg>

                    Simpan Perubahan

                </button>

                <a href="{{ route('prodi.show', $prodi->id) }}"
                   class="edit-btn edit-btn-back">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round">
                        <path d="m15 18-6-6 6-6"/>
                        <path d="M9 12h12"/>
                    </svg>

                    Batalkan

                </a>

            </div>

        </form>

    </section>

</div>

@endsection
