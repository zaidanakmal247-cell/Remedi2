<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Lamaran\Models\Lamaran;
use Modules\Lowongan\Models\Lowongan;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $data = $user->isAdmin()
            ? ['jumlahLowongan' => Lowongan::count(), 'jumlahLamaran' => Lamaran::count()]
            : ['lamaranSaya' => $user->lamarans()->with('lowongan')->latest()->get()];

        return view('dashboard', $data);
    }
}
