<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Nilai;
use App\Models\Jadwal;
use App\Models\MataKuliah;

class DashboardController extends Controller
{
    public function admin()
    {
        $jumlahUser = User::count();
        $jumlahNilai = Nilai::count();
        $jumlahJadwal = Jadwal::count();
        $jumlahMatkul = MataKuliah::count();

        return view('admin.dashboard', compact(
            'jumlahUser',
            'jumlahNilai',
            'jumlahJadwal',
            'jumlahMatkul'
        ));
    }
}