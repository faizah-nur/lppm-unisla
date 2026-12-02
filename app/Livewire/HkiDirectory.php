<?php

namespace App\Livewire;

use App\Models\Hki;
use Livewire\Component;
use Livewire\WithPagination;

class HkiDirectory extends Component
{
    use WithPagination;

    public $search = '';
    public $filterJenis = '';
    public $filterKategori = '';

    // Reset halaman jika filter berubah
    public function updating($property)
    {
        if (in_array($property, ['search', 'filterJenis', 'filterKategori'])) {
            $this->resetPage();
        }
    }

    public function render()
    {
        // Hitung total untuk label di header & donut chart
        $totalHakCipta = Hki::where('jenis_ki', 'Hak Cipta')->count();
        $totalPaten = Hki::whereIn('jenis_ki', ['Paten', 'Paten Sederhana'])->count();
        $totalLainnya = Hki::whereNotIn('jenis_ki', ['Hak Cipta', 'Paten', 'Paten Sederhana'])->count();

        // Data rekapan HKI pertahun (5 tahun terakhir)
        $currentYear = (int) date('Y');
        $startYear = $currentYear - 4;
        $yearsRange = range($startYear, $currentYear);

        $yearlyRows = Hki::whereBetween('tahun_permohonan', [$startYear, $currentYear])
            ->selectRaw('tahun_permohonan, jenis_ki, count(*) as total')
            ->groupBy('tahun_permohonan', 'jenis_ki')
            ->get();

        $chartTotals = [];
        $chartHakCipta = [];
        $chartPaten = [];
        $chartLainnya = [];

        foreach ($yearsRange as $yr) {
            $rowsForYear = $yearlyRows->where('tahun_permohonan', $yr);
            $hakCiptaCount = (int) $rowsForYear->where('jenis_ki', 'Hak Cipta')->sum('total');
            $patenCount = (int) $rowsForYear->whereIn('jenis_ki', ['Paten', 'Paten Sederhana'])->sum('total');
            $lainnyaCount = (int) $rowsForYear->whereNotIn('jenis_ki', ['Hak Cipta', 'Paten', 'Paten Sederhana'])->sum('total');

            $chartHakCipta[] = $hakCiptaCount;
            $chartPaten[] = $patenCount;
            $chartLainnya[] = $lainnyaCount;
            $chartTotals[] = $hakCiptaCount + $patenCount + $lainnyaCount;
        }

        $donutLabels = ['Hak Cipta', 'Paten'];
        $donutValues = [$totalHakCipta, $totalPaten];
        $donutColors = ['#f59e0b', '#10b981'];

        if ($totalLainnya > 0) {
            $donutLabels[] = 'Jenis Lainnya';
            $donutValues[] = $totalLainnya;
            $donutColors[] = '#3b82f6';
        }

        $jenisKiList = Hki::whereNotNull('jenis_ki')
            ->where('jenis_ki', '!=', '')
            ->select('jenis_ki')
            ->distinct()
            ->orderBy('jenis_ki')
            ->pluck('jenis_ki');

        $categories = Hki::whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        // Query utama
        $hkis = Hki::when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('judul', 'like', '%' . $this->search . '%')
                        ->orWhere('inventor', 'like', '%' . $this->search . '%')
                        ->orWhere('kategori', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterJenis, fn ($q) => $q->where('jenis_ki', $this->filterJenis))
            ->when($this->filterKategori, fn ($q) => $q->where('kategori', $this->filterKategori))
            ->latest('tahun_permohonan')
            ->paginate(9); // 9 card per halaman (3x3 grid)

        return view('livewire.hki-directory', [
            'hkis' => $hkis,
            'jenisKiList' => $jenisKiList,
            'categories' => $categories,
            'totalHakCipta' => $totalHakCipta,
            'totalPaten' => $totalPaten,
            'chartLabels' => array_map('strval', $yearsRange),
            'chartTotals' => $chartTotals,
            'chartHakCipta' => $chartHakCipta,
            'chartPaten' => $chartPaten,
            'chartLainnya' => $chartLainnya,
            'donutLabels' => $donutLabels,
            'donutValues' => $donutValues,
            'donutColors' => $donutColors,
        ])->layout('layouts.app');
    }
}