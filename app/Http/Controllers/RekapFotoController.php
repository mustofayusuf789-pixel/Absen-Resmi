<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class RekapFotoController extends Controller
{
    /**
     * Menampilkan halaman upload foto rekapan & hitung ulang syarat kehadiran 80%.
     */
    public function index()
    {
        $daftarKelas = Siswa::select('kelas')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        return view('admin.rekap_foto', compact('daftarKelas'));
    }
}