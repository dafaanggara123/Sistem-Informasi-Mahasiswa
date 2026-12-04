<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalMahasiswa = Mahasiswa::count();
        $totalProdi = Prodi::count();

        // Menghitung mahasiswa berdasarkan nama Prodi
        // Pencocokan tidak membedakan huruf besar dan kecil.
        $studentCounts = Mahasiswa::query()
            ->selectRaw('LOWER(TRIM(prodi)) as prodi_key, COUNT(*) as total')
            ->whereNotNull('prodi')
            ->whereRaw("TRIM(prodi) <> ''")
            ->groupByRaw('LOWER(TRIM(prodi))')
            ->pluck('total', 'prodi_key');

        // Mengambil semua Prodi, termasuk yang belum memiliki mahasiswa
        $prodiList = Prodi::query()
            ->orderBy('nama')
            ->get(['id', 'kode', 'nama']);

        $colors = [
            '#547C78',
            '#315F91',
            '#B77B61',
            '#8A9AA7',
            '#A5A58D',
            '#A66A80'
        ];

        $assignedTotal = 0;

        $mahasiswaPerProdi = $prodiList->values()->map(
            function ($prodi, $index) use (
                $studentCounts,
                $colors,
                &$assignedTotal
            ) {
                $key = mb_strtolower(trim($prodi->nama));

                $total = (int) ($studentCounts->get($key) ?? 0);

                $assignedTotal += $total;

                return (object) [
                    'id' => $prodi->id,
                    'kode' => $prodi->kode,
                    'prodi' => $prodi->nama,
                    'total' => $total,
                    'persentase' => 0,
                    'warna' => $colors[$index % count($colors)]
                ];
            }
        );

        // Menampung data mahasiswa yang nama Prodinya
        // belum cocok dengan daftar Prodi.
        $belumTerpetakan = max(0, $totalMahasiswa - $assignedTotal);

        if ($belumTerpetakan > 0) {
            $mahasiswaPerProdi->push((object) [
                'id' => null,
                'kode' => 'LAINNYA',
                'prodi' => 'Belum Terpetakan',
                'total' => $belumTerpetakan,
                'persentase' => 0,
                'warna' => '#9AA5B1'
            ]);
        }

        // Membuat data persentase untuk grafik lingkaran
        $currentAngle = 0;
        $chartSegments = [];

        $mahasiswaPerProdi = $mahasiswaPerProdi->map(
            function ($item) use (
                $totalMahasiswa,
                &$currentAngle,
                &$chartSegments
            ) {
                $item->persentase = $totalMahasiswa > 0
                    ? round(($item->total / $totalMahasiswa) * 100, 1)
                    : 0;

                $angle = $totalMahasiswa > 0
                    ? ($item->total / $totalMahasiswa) * 360
                    : 0;

                if ($angle > 0) {
                    $endAngle = $currentAngle + $angle;

                    $chartSegments[] = sprintf(
                        '%s %.2fdeg %.2fdeg',
                        $item->warna,
                        $currentAngle,
                        $endAngle
                    );

                    $currentAngle = $endAngle;
                }

                return $item;
            }
        );

        $chartGradient = count($chartSegments) > 0
            ? implode(', ', $chartSegments)
            : '#E8EDF2 0deg 360deg';

        // Jumlah Prodi yang memiliki mahasiswa
        $prodiDenganMahasiswa = $mahasiswaPerProdi
            ->filter(function ($item) {
                return $item->total > 0 && $item->kode !== 'LAINNYA';
            })
            ->count();

        // Lima mahasiswa terbaru
        $mahasiswaTerbaru = Mahasiswa::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalMahasiswa',
            'totalProdi',
            'mahasiswaPerProdi',
            'chartGradient',
            'prodiDenganMahasiswa',
            'mahasiswaTerbaru'
        ));
    }
}
