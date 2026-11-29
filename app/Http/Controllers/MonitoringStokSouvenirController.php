<?php

namespace App\Http\Controllers;

use App\Models\ListSouvenirModel;
use App\Models\OperationalSouvenirModel;

class MonitoringStokSouvenirController extends Controller
{
    public function index()
    {
        $souvenirs = ListSouvenirModel::all();

        $totalJenisSouvenir = $souvenirs->count();

        $totalStokTersisa = (int) $souvenirs->sum('sisa');

        $totalSouvenirKeluar = (int) OperationalSouvenirModel::sum('jumlah');

        $totalKeluarPerSouvenir = OperationalSouvenirModel::selectRaw(
            'souvenir_id, SUM(jumlah) as total_keluar'
        )
            ->groupBy('souvenir_id')
            ->pluck('total_keluar', 'souvenir_id');

        return view('content.souvenir.monitoring-stok', compact(
            'souvenirs',
            'totalJenisSouvenir',
            'totalStokTersisa',
            'totalSouvenirKeluar',
            'totalKeluarPerSouvenir'
        ));
    }
}
