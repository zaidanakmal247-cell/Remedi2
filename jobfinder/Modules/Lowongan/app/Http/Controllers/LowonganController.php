<?php

namespace Modules\Lowongan\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\Lowongan\Http\Requests\LowonganRequest;
use Modules\Lowongan\Models\Lowongan;

class LowonganController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));

        $lowongans = Lowongan::query()
            ->when($cari !== '', fn ($query) => $query->where(function ($query) use ($cari) {
                $query->where('posisi', 'like', "%{$cari}%")
                    ->orWhere('perusahaan', 'like', "%{$cari}%")
                    ->orWhere('lokasi_kerja', 'like', "%{$cari}%");
            }))
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('lowongan::index', compact('lowongans', 'cari'));
    }

    public function create()
    {
        return view('lowongan::create', ['lowongan' => new Lowongan]);
    }

    public function store(LowonganRequest $request)
    {
        Lowongan::create($request->validated());

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function edit(Lowongan $lowongan)
    {
        return view('lowongan::edit', compact('lowongan'));
    }

    public function update(LowonganRequest $request, Lowongan $lowongan)
    {
        $lowongan->update($request->validated());

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil diubah.');
    }

    public function destroy(Lowongan $lowongan)
    {
        // Lamaran ikut terhapus oleh foreign key, file CV-nya harus dihapus di sini.
        $berkas = $lowongan->lamarans()->whereNotNull('cv_file')->pluck('cv_file')->all();

        $lowongan->delete();
        Storage::disk('public')->delete($berkas);

        return redirect()->route('lowongan.index')->with('success', 'Lowongan berhasil dihapus.');
    }
}
