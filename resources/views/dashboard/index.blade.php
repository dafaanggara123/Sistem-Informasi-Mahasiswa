
@extends('layouts.sim')

@section('title', 'Dashboard')

@section('content')

<style>
    .sim-dashboard {
        --navy: #202C39;
        --teal: #547C78;
        --blue: #315F91;
        --bronze: #B77B61;
        --muted: #83909E;
        --border: #E8EBEF;

        display: grid;
        gap: 24px;
        color: var(--navy);
        padding-bottom: 18px;
    }

    /* HEADER */
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 7px 0 8px;
        animation: fadeUp .55s ease both;
    }

    .header-eyebrow {
        display: flex;
        align-items: center;
        gap: 9px;
        color: var(--teal);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        margin-bottom: 10px;
    }

    .header-eyebrow::before {
        content: "";
        width: 24px;
        height: 2px;
        background: var(--bronze);
    }

    .dashboard-header h1 {
        margin: 0 0 9px;
        font-size: 29px;
        line-height: 1.2;
        font-weight: 750;
        letter-spacing: -.8px;
        color: var(--navy);
    }

    .dashboard-header p {
        margin: 0;
        font-size: 13px;
        color: var(--muted);
    }

    .header-date {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 12px 16px;
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 10px;
        color: #657386;
        font-size: 11px;
        box-shadow: 0 4px 15px rgba(32,44,57,.035);
        white-space: nowrap;
    }

    .date-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--teal);
        box-shadow: 0 0 0 4px rgba(84,124,120,.12);
    }

    /* STATISTIC CARDS */
    .metric-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
    }

    .metric-card {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        min-height: 155px;
        padding: 22px;
        border: 1px solid var(--border);
        border-radius: 14px;
        background: linear-gradient(145deg, #FFFFFF, #FBFCFD);
        box-shadow: 0 5px 18px rgba(32,44,57,.045);
        animation: fadeUp .6s ease both;
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .metric-card:nth-child(2) {
        animation-delay: .08s;
    }

    .metric-card:nth-child(3) {
        animation-delay: .16s;
    }

    .metric-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 13px 28px rgba(32,44,57,.10);
    }

    .metric-card::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 145px;
        height: 145px;
        right: -65px;
        bottom: -80px;
        border-radius: 50%;
        background: var(--accent-soft);
        transition: transform .35s ease;
    }

    .metric-card:hover::after {
        transform: scale(1.5);
    }

    .metric-card.primary {
        --accent-soft: rgba(255,255,255,.08);
        background: linear-gradient(140deg, #202C39, #30495B);
        border-color: #30495B;
        color: #FFFFFF;
    }

    .metric-card.secondary {
        --accent-soft: rgba(84,124,120,.09);
    }

    .metric-card.tertiary {
        --accent-soft: rgba(183,123,97,.10);
    }

    .metric-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 23px;
    }

    .metric-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        border-radius: 12px;
        font-size: 19px;
    }

    .primary .metric-icon {
        background: rgba(255,255,255,.12);
        color: #E6D9BE;
    }

    .secondary .metric-icon {
        background: #EAF1EF;
        color: var(--teal);
    }

    .tertiary .metric-icon {
        background: #F6EEE9;
        color: var(--bronze);
    }

    .metric-tag {
        padding: 6px 10px;
        background: rgba(125,140,155,.09);
        border-radius: 20px;
        color: #84909C;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .6px;
    }

    .primary .metric-tag {
        background: rgba(255,255,255,.12);
        color: #D6E0E5;
    }

    .metric-label {
        font-size: 12px;
        color: #8290A0;
        margin-bottom: 8px;
    }

    .primary .metric-label {
        color: #CAD5DF;
    }

    .metric-value {
        font-size: 34px;
        font-weight: 750;
        color: var(--navy);
        line-height: 1;
        letter-spacing: -1px;
    }

    .primary .metric-value {
        color: #FFFFFF;
    }

    .metric-description {
        margin-top: 11px;
        font-size: 10px;
        color: #96A1AE;
    }

    .primary .metric-description {
        color: #BAC9D3;
    }

    /* PANEL */
    .dashboard-panel {
        padding: 24px;
        border-radius: 14px;
        border: 1px solid var(--border);
        background: #FFFFFF;
        box-shadow: 0 5px 18px rgba(32,44,57,.04);
        animation: fadeUp .65s ease both;
    }

    .panel-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 26px;
    }

    .panel-header h3 {
        margin: 0 0 7px;
        color: var(--navy);
        font-size: 16px;
        font-weight: 750;
    }

    .panel-header p {
        margin: 0;
        color: var(--muted);
        font-size: 12px;
    }

    .panel-badge {
        padding: 7px 11px;
        background: #EDF3F1;
        border-radius: 20px;
        color: var(--teal);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .6px;
        white-space: nowrap;
    }

    /* DISTRIBUTION */
    .distribution-layout {
        display: grid;
        grid-template-columns: 290px minmax(0, 1fr);
        gap: 30px;
        align-items: center;
    }

    .donut-area {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 12px;
    }

    .donut-chart {
        width: 220px;
        height: 220px;
        flex-shrink: 0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: conic-gradient({{ $chartGradient }});
        position: relative;
        filter: drop-shadow(0 7px 12px rgba(32,44,57,.10));
        animation: chartReveal 1s ease both;
    }

    .donut-chart::before {
        content: "";
        position: absolute;
        inset: 30px;
        background: #FFFFFF;
        border-radius: 50%;
        box-shadow: inset 0 2px 7px rgba(32,44,57,.045);
    }

    .donut-center {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .donut-center strong {
        display: block;
        font-size: 39px;
        line-height: 1;
        color: var(--navy);
        font-weight: 800;
        letter-spacing: -1.5px;
    }

    .donut-center span {
        display: block;
        color: #8995A3;
        font-size: 11px;
        margin-top: 7px;
    }

    .donut-center small {
        display: block;
        margin-top: 10px;
        font-size: 9px;
        letter-spacing: .7px;
        color: var(--teal);
        font-weight: 800;
    }

    .distribution-legend {
        display: grid;
        gap: 12px;
    }

    .legend-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 16px;
        background: #FBFCFD;
        border: 1px solid #EDF0F3;
        border-radius: 11px;
        transition: background .2s ease, transform .2s ease;
    }

    .legend-row:hover {
        background: #F3F7F6;
        transform: translateX(3px);
    }

    .legend-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .legend-color {
        width: 12px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 5px;
    }

    .legend-name {
        color: var(--navy);
        font-size: 12px;
        font-weight: 750;
    }

    .legend-code {
        color: #A0AAB5;
        margin-top: 4px;
        font-size: 10px;
    }

    .legend-value {
        text-align: right;
        flex-shrink: 0;
    }

    .legend-value strong {
        display: block;
        font-size: 17px;
        color: var(--navy);
        font-weight: 750;
    }

    .legend-value span {
        display: inline-block;
        margin-top: 4px;
        font-size: 10px;
        color: var(--teal);
        font-weight: 700;
    }

    .distribution-summary {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
    }

    .summary-chip {
        padding: 10px 13px;
        border-radius: 8px;
        background: #F4F6F7;
        color: #728091;
        font-size: 10px;
    }

    .summary-chip strong {
        color: var(--navy);
    }

    /* TABLE */
    .latest-header-link {
        text-decoration: none;
        color: var(--teal);
        font-size: 11px;
        font-weight: 750;
        transition: color .2s ease;
        white-space: nowrap;
    }

    .latest-header-link:hover {
        color: var(--bronze);
    }

    .latest-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .latest-table {
        border-collapse: collapse;
        width: 100%;
        min-width: 590px;
    }

    .latest-table th {
        padding: 14px 16px;
        background: #F3F5F6;
        color: #7A8795;
        text-align: left;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .latest-table th:first-child {
        border-radius: 8px 0 0 8px;
    }

    .latest-table th:last-child {
        border-radius: 0 8px 8px 0;
    }

    .latest-table td {
        padding: 16px;
        border-bottom: 1px solid #EDF0F3;
        color: #667587;
        font-size: 11px;
    }

    .latest-table tbody tr {
        transition: background .2s ease;
    }

    .latest-table tbody tr:hover {
        background: #FAFBFB;
    }

    .latest-table tbody tr:last-child td {
        border-bottom: none;
    }

    .student-number {
        color: #A0AAB5;
        font-weight: 650;
    }

    .student-nim {
        color: var(--blue);
        font-weight: 700;
    }

    .student-name {
        color: var(--navy);
        font-weight: 750;
    }

    .student-prodi {
        display: inline-block;
        padding: 7px 10px;
        background: #EAF1EF;
        color: var(--teal);
        border-radius: 6px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .empty-state {
        padding: 30px;
        background: #F7F8F9;
        border: 1px dashed #DCE2E7;
        border-radius: 10px;
        text-align: center;
        color: #8290A0;
        font-size: 12px;
    }

    /* ANIMASI */
    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(13px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes chartReveal {
        from {
            opacity: .3;
            transform: scale(.92) rotate(-12deg);
        }
        to {
            opacity: 1;
            transform: scale(1) rotate(0);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sim-dashboard *,
        .sim-dashboard *::before,
        .sim-dashboard *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    /* RESPONSIVE */
    @media(max-width: 950px) {
        .metric-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .distribution-layout {
            grid-template-columns: 1fr;
            gap: 18px;
        }
    }

    @media(max-width: 600px) {
        .dashboard-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .metric-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-panel {
            padding: 17px;
        }

        .panel-header {
            flex-direction: column;
        }

        .donut-chart {
            width: 190px;
            height: 190px;
        }

        .donut-chart::before {
            inset: 26px;
        }
    }
</style>

<div class="sim-dashboard">

    {{-- HEADER --}}
    <header class="dashboard-header">
        <div>
            <div class="header-eyebrow">
                SISTEM INFORMASI AKADEMIK
            </div>

            <h1>Dashboard Overview</h1>

            <p>
                Ringkasan dan pemantauan data akademik mahasiswa.
            </p>
        </div>

        <div class="header-date">
            <span class="date-dot"></span>
            {{ now()->format('d F Y') }}
        </div>
    </header>

    {{-- STATISTIK --}}
    <div class="metric-grid">

        <div class="metric-card primary">
            <div class="metric-top">
                <div class="metric-icon">M</div>
                <span class="metric-tag">MAHASISWA</span>
            </div>

            <div class="metric-label">Total Mahasiswa</div>

            <div class="metric-value">
                {{ number_format($totalMahasiswa) }}
            </div>

            <div class="metric-description">
                Jumlah mahasiswa yang terdaftar.
            </div>
        </div>

        <div class="metric-card secondary">
            <div class="metric-top">
                <div class="metric-icon">P</div>
                <span class="metric-tag">AKADEMIK</span>
            </div>

            <div class="metric-label">Total Program Studi</div>

            <div class="metric-value">
                {{ number_format($totalProdi) }}
            </div>

            <div class="metric-description">
                Total program studi tersedia.
            </div>
        </div>

        <div class="metric-card tertiary">
            <div class="metric-top">
                <div class="metric-icon">A</div>
                <span class="metric-tag">DISTRIBUSI</span>
            </div>

            <div class="metric-label">Prodi Aktif</div>

            <div class="metric-value">
                {{ number_format($prodiDenganMahasiswa) }}
            </div>

            <div class="metric-description">
                Prodi yang sudah memiliki mahasiswa.
            </div>
        </div>

    </div>

    {{-- DISTRIBUSI MAHASISWA --}}
    <section class="dashboard-panel">

        <div class="panel-header">
            <div>
                <h3>Distribusi Mahasiswa</h3>

                <p>
                    Perbandingan jumlah mahasiswa berdasarkan program studi.
                </p>
            </div>

            <span class="panel-badge">
                STATISTIK AKADEMIK
            </span>
        </div>

        @if($totalMahasiswa > 0)

            <div class="distribution-layout">

                {{-- DONUT --}}
                <div class="donut-area">

                    <div class="donut-chart">

                        <div class="donut-center">
                            <strong>
                                {{ number_format($totalMahasiswa) }}
                            </strong>

                            <span>Total Mahasiswa</span>

                            <small>DATA AKADEMIK</small>
                        </div>

                    </div>

                </div>

                {{-- LEGENDA --}}
                <div>

                    <div class="distribution-legend">

                        @foreach($mahasiswaPerProdi as $item)

                            <div class="legend-row">

                                <div class="legend-left">

                                    <span
                                        class="legend-color"
                                        style="background: {{ $item->warna }};"
                                    ></span>

                                    <div>
                                        <div class="legend-name">
                                            {{ $item->prodi }}
                                        </div>

                                        <div class="legend-code">
                                            Kode: {{ $item->kode }}
                                        </div>
                                    </div>

                                </div>

                                <div class="legend-value">
                                    <strong>
                                        {{ number_format($item->total) }}
                                    </strong>

                                    <span>
                                        {{ $item->persentase }}%
                                    </span>
                                </div>

                            </div>

                        @endforeach

                    </div>

                    <div class="distribution-summary">

                        <div class="summary-chip">
                            <strong>{{ $prodiDenganMahasiswa }}</strong>
                            Prodi aktif
                        </div>

                        <div class="summary-chip">
                            <strong>{{ $totalProdi }}</strong>
                            Total Prodi
                        </div>

                        <div class="summary-chip">
                            <strong>{{ number_format($totalMahasiswa) }}</strong>
                            Total mahasiswa
                        </div>

                    </div>

                </div>

            </div>

        @else

            <div class="empty-state">
                Belum ada data mahasiswa untuk ditampilkan.
            </div>

        @endif

    </section>

    {{-- MAHASISWA TERBARU --}}
    <section class="dashboard-panel">

        <div class="panel-header">

            <div>
                <h3>Mahasiswa Terbaru</h3>

                <p>
                    Lima data mahasiswa terakhir yang ditambahkan.
                </p>
            </div>

            <a href="{{ route('mahasiswa.index') }}"
               class="latest-header-link">
                Lihat Semua Mahasiswa →
            </a>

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
                            <td class="student-number">
                                {{ $index + 1 }}
                            </td>

                            <td class="student-nim">
                                {{ $mahasiswa->nim }}
                            </td>

                            <td class="student-name">
                                {{ $mahasiswa->nama }}
                            </td>

                            <td>
                                <span class="student-prodi">
                                    {{ $mahasiswa->prodi ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $mahasiswa->created_at
                                    ? $mahasiswa->created_at->format('d M Y')
                                    : '-' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    Belum ada data mahasiswa.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>

@endsection
