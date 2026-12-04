
@extends('layouts.sim')

@section('title', 'Dashboard')

@section('content')

<style>
    .dashboard-wrapper {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .dashboard-heading h1 {
        font-size: 26px;
        font-weight: 700;
        color: #202c39;
        margin-bottom: 7px;
    }

    .dashboard-heading p {
        color: #718096;
        font-size: 14px;
    }

    /* Statistik utama */
    .statistics-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .stat-card {
        background: #ffffff;
        border: 1px solid #e5eaf0;
        border-radius: 14px;
        padding: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 4px 15px rgba(32, 44, 57, 0.04);
    }

    .stat-info h3 {
        color: #718096;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 12px;
    }

    .stat-info .stat-value {
        color: #202c39;
        font-size: 36px;
        font-weight: 700;
        line-height: 1;
    }

    .stat-info p {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 12px;
    }

    /* Lingkaran statistik */
    .stat-circle {
        width: 112px;
        height: 112px;
        flex-shrink: 0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        background: conic-gradient(
            var(--circle-color) 360deg,
            #e9eef3 360deg
        );
    }

    .stat-circle::before {
        content: "";
        position: absolute;
        width: 87px;
        height: 87px;
        background: #ffffff;
        border-radius: 50%;
    }

    .stat-circle-content {
        position: relative;
        text-align: center;
    }

    .stat-circle-content strong {
        display: block;
        font-size: 27px;
        color: #202c39;
        line-height: 1.2;
    }

    .stat-circle-content span {
        color: #718096;
        font-size: 10px;
    }

    /* Panel */
    .dashboard-panel {
        background: #ffffff;
        border: 1px solid #e5eaf0;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(32, 44, 57, 0.04);
    }

    .panel-heading {
        margin-bottom: 25px;
    }

    .panel-heading h3 {
        color: #202c39;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .panel-heading p {
        font-size: 13px;
        color: #8290a2;
    }

    /* Circular progress Prodi */
    .distribution-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
        gap: 25px;
    }

    .distribution-card {
        background: #f8fafc;
        border: 1px solid #edf1f5;
        padding: 22px 15px;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        transition: transform 0.2s ease,
                    box-shadow 0.2s ease;
    }

    .distribution-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 7px 18px rgba(32, 44, 57, 0.07);
    }

    .circle-progress {
        width: 145px;
        height: 145px;
        position: relative;
        margin-bottom: 17px;
    }

    .circle-progress svg {
        width: 100%;
        height: 100%;
        transform: rotate(-90deg);
    }

    .circle-progress .track {
        fill: none;
        stroke: #e5ebf0;
        stroke-width: 10;
    }

    .circle-progress .progress {
        fill: none;
        stroke: #547c78;
        stroke-width: 10;
        stroke-linecap: round;
        transition: stroke-dashoffset 0.8s ease;
    }

    .circle-center {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .circle-center strong {
        color: #202c39;
        font-size: 27px;
        font-weight: 700;
    }

    .circle-center span {
        color: #8290a2;
        font-size: 11px;
    }

    .distribution-card h4 {
        color: #202c39;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .distribution-card p {
        color: #718096;
        font-size: 12px;
    }

    /* Mahasiswa terbaru */
    .latest-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .latest-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .latest-table th {
        background: #f3f6f9;
        color: #526176;
        text-align: left;
        padding: 14px;
        white-space: nowrap;
        font-weight: 600;
    }

    .latest-table td {
        padding: 15px 14px;
        color: #526176;
        border-bottom: 1px solid #edf1f5;
    }

    .latest-table tbody tr:hover {
        background: #f8fafc;
    }

    .latest-link {
        display: inline-block;
        margin-top: 18px;
        padding: 10px 16px;
        background: #202c39;
        color: white;
        text-decoration: none;
        border-radius: 7px;
        font-size: 12px;
        transition: background 0.2s ease;
    }

    .latest-link:hover {
        background: #547c78;
    }

    .empty-state {
        padding: 30px;
        border-radius: 10px;
        background: #f8fafc;
        color: #718096;
        text-align: center;
    }

    @media(max-width: 700px) {
        .statistics-grid {
            grid-template-columns: 1fr;
        }

        .stat-card {
            padding: 20px;
        }

        .stat-circle {
            width: 95px;
            height: 95px;
        }

        .stat-circle::before {
            width: 73px;
            height: 73px;
        }

        .stat-circle-content strong {
            font-size: 23px;
        }

        .distribution-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 420px) {
        .distribution-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-wrapper">

    {{-- Header --}}
    <div class="dashboard-heading">
        <h1>Dashboard</h1>

        <p>
            Ringkasan informasi dan statistik Sistem Informasi Mahasiswa.
        </p>
    </div>

    {{-- Statistik utama --}}
    <div class="statistics-grid">

        <div class="stat-card">

            <div class="stat-info">
                <h3>Total Mahasiswa</h3>

                <div class="stat-value">
                    {{ number_format($totalMahasiswa) }}
                </div>

                <p>Jumlah mahasiswa terdaftar</p>
            </div>

            <div class="stat-circle" style="--circle-color:#547c78;">
                <div class="stat-circle-content">
                    <strong>{{ number_format($totalMahasiswa) }}</strong>
                    <span>Mahasiswa</span>
                </div>
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-info">
                <h3>Total Program Studi</h3>

                <div class="stat-value">
                    {{ number_format($totalProdi) }}
                </div>

                <p>Program studi terdaftar</p>
            </div>

            <div class="stat-circle" style="--circle-color:#315f91;">
                <div class="stat-circle-content">
                    <strong>{{ number_format($totalProdi) }}</strong>
                    <span>Program Studi</span>
                </div>
            </div>

        </div>

    </div>

    {{-- Sebaran Mahasiswa --}}
    <div class="dashboard-panel">

        <div class="panel-heading">
            <h3>Sebaran Mahasiswa per Program Studi</h3>

            <p>
                Visualisasi persentase jumlah mahasiswa pada setiap program studi.
            </p>
        </div>

        @if($mahasiswaPerProdi->count() > 0)

            <div class="distribution-grid">

                @foreach($mahasiswaPerProdi as $item)

                    @php
                        $persentase = $totalMahasiswa > 0
                            ? round(($item->total / $totalMahasiswa) * 100)
                            : 0;

                        $circumference = 276.46;

                        $offset = $circumference -
                            ($circumference * $persentase / 100);
                    @endphp

                    <div class="distribution-card">

                        <div class="circle-progress">

                            <svg viewBox="0 0 100 100">

                                <circle
                                    class="track"
                                    cx="50"
                                    cy="50"
                                    r="44"
                                />

                                <circle
                                    class="progress"
                                    cx="50"
                                    cy="50"
                                    r="44"
                                    stroke-dasharray="{{ $circumference }}"
                                    stroke-dashoffset="{{ $offset }}"
                                />

                            </svg>

                            <div class="circle-center">
                                <strong>{{ $persentase }}%</strong>
                                <span>Mahasiswa</span>
                            </div>

                        </div>

                        <h4>{{ $item->prodi }}</h4>

                        <p>
                            {{ number_format($item->total) }}
                            Mahasiswa
                        </p>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty-state">
                Belum ada data mahasiswa untuk ditampilkan.
            </div>

        @endif

    </div>

    {{-- Mahasiswa Terbaru --}}
    <div class="dashboard-panel">

        <div class="panel-heading">
            <h3>Mahasiswa Terbaru</h3>

            <p>
                Lima mahasiswa terakhir yang ditambahkan ke sistem.
            </p>
        </div>

        <div class="latest-table-wrapper">

            <table class="latest-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Program Studi</th>
                        <th>Tanggal Ditambahkan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($mahasiswaTerbaru as $index => $mahasiswa)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>{{ $mahasiswa->nim }}</td>

                            <td>
                                <strong>{{ $mahasiswa->nama }}</strong>
                            </td>

                            <td>
                                {{ $mahasiswa->prodi ?? '-' }}
                            </td>

                            <td>
                                {{ $mahasiswa->created_at
                                    ? $mahasiswa->created_at->format('d M Y')
                                    : '-' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" style="text-align:center; padding:25px;">
                                Belum Ada Data Mahasiswa
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <a href="{{ route('mahasiswa.index') }}" class="latest-link">
            Lihat Seluruh Mahasiswa →
        </a>

    </div>

</div>

@endsection
