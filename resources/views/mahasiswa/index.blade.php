
@extends('layouts.sim')

@section('title', 'Data Mahasiswa')

@section('content')

<div class="page-heading">
    <div>
        <h1>Data Mahasiswa</h1>
        <p class="muted">
            Kelola, cari, dan filter informasi mahasiswa.
        </p>
    </div>

    <a href="{{ route('mahasiswa.create') }}" class="btn primary">
        + Tambah Mahasiswa
    </a>
</div>

<div class="card">

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form pencarian dan filter --}}
    <form method="GET"
          action="{{ route('mahasiswa.index') }}"
          style="display:flex; flex-wrap:wrap; align-items:end; gap:12px; margin-bottom:24px;">

        <div class="form-group"
             style="flex:2 1 250px; margin-bottom:0;">

            <label for="search">Cari Mahasiswa</label>

            <input
                type="search"
                name="search"
                id="search"
                value="{{ $search }}"
                placeholder="Masukkan NIM, nama, atau email..."
            >
        </div>

        <div class="form-group"
             style="flex:1 1 190px; margin-bottom:0;">

            <label for="prodi">Filter Program Studi</label>

            <select
                name="prodi"
                id="prodi"
                style="width:100%; padding:12px; border:1px solid #d5dce5; border-radius:5px; font-size:14px;"
            >
                <option value="">Semua Program Studi</option>

                @foreach($prodiOptions as $option)
                    <option
                        value="{{ $option }}"
                        {{ $prodiFilter === $option ? 'selected' : '' }}
                    >
                        {{ $option }}
                    </option>
                @endforeach

            </select>
        </div>

        <button type="submit" class="btn primary">
            Cari
        </button>

        <a href="{{ route('mahasiswa.index') }}"
           class="btn secondary">
            Reset
        </a>

    </form>

    {{-- Informasi hasil pencarian --}}
    @if($search !== '' || $prodiFilter !== '')
        <p class="muted" style="margin-bottom:16px;">
            Menampilkan {{ $mahasiswas->total() }} data mahasiswa.

            @if($search !== '')
                Pencarian: "{{ $search }}".
            @endif

            @if($prodiFilter !== '')
                Program Studi: {{ $prodiFilter }}.
            @endif
        </p>
    @endif

    {{-- Tabel data mahasiswa --}}
    <div style="overflow-x:auto;">

        <table>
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
                        <td>
                            {{ $mahasiswas->firstItem() + $index }}
                        </td>

                        <td>{{ $mahasiswa->nim }}</td>
                        <td>{{ $mahasiswa->nama }}</td>
                        <td>{{ $mahasiswa->prodi ?? '-' }}</td>
                        <td>{{ $mahasiswa->angkatan ?? '-' }}</td>
                        <td>{{ $mahasiswa->email ?? '-' }}</td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('mahasiswa.show', $mahasiswa->id) }}"
                                   class="btn secondary">
                                    Detail
                                </a>

                                <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}"
                                   class="btn primary">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('mahasiswa.destroy', $mahasiswa->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn danger">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7"
                            style="text-align:center; padding:35px;">

                            @if($search !== '' || $prodiFilter !== '')
                                <strong>Data Tidak Ditemukan</strong>

                                <p class="muted">
                                    Coba gunakan kata kunci atau filter lainnya.
                                </p>
                            @else
                                <strong>Belum Ada Data Mahasiswa</strong>

                                <p class="muted">
                                    Silakan tambahkan data mahasiswa terlebih dahulu.
                                </p>
                            @endif

                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>

    </div>

    {{-- Pagination --}}
    <div style="margin-top:20px;">
        {{ $mahasiswas->links() }}
    </div>

</div>

@endsection
