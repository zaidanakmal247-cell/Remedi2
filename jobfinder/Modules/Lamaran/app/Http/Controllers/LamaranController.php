<?php

namespace Modules\Lamaran\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\Lamaran\Http\Requests\LamaranRequest;
use Modules\Lamaran\Models\Lamaran;
use Modules\Lowongan\Models\Lowongan;

class LamaranController extends Controller
{
    /** Halaman Blade. Isi tabelnya diambil lewat AJAX dari method data(). */
    public function index()
    {
        $lowongans = Lowongan::orderBy('posisi')->get(['id', 'posisi', 'perusahaan']);

        return view('lamaran::index', compact('lowongans'));
    }

    public function data(Request $request): JsonResponse
    {
        $user = $request->user();

        $lamarans = Lamaran::with(['lowongan', 'user'])
            ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id))
            ->latest()
            ->latest('id')
            ->get()
            ->map(fn (Lamaran $lamaran) => $this->format($lamaran));

        return response()->json(['data' => $lamarans]);
    }

    public function store(LamaranRequest $request): JsonResponse
    {
        $lamaran = new Lamaran($this->dataDariRequest($request));
        $lamaran->user_id = $request->user()->id;
        $lamaran->save();

        return response()->json([
            'message' => 'Lamaran berhasil dikirim.',
            'data' => $this->format($lamaran),
        ], 201);
    }

    public function update(LamaranRequest $request, Lamaran $lamaran): JsonResponse
    {
        $cvLama = $lamaran->cv_file;
        $lamaran->update($this->dataDariRequest($request));

        if ($request->hasFile('cv_file') && $cvLama) {
            Storage::disk('public')->delete($cvLama);
        }

        return response()->json([
            'message' => 'Lamaran berhasil diubah.',
            'data' => $this->format($lamaran->refresh()),
        ]);
    }

    public function destroy(Request $request, Lamaran $lamaran): JsonResponse
    {
        abort_unless(
            $request->user()->isAdmin() || $lamaran->user_id === $request->user()->id,
            403,
            'Anda tidak boleh menghapus lamaran ini.'
        );

        if ($lamaran->cv_file) {
            Storage::disk('public')->delete($lamaran->cv_file);
        }
        $lamaran->delete();

        return response()->json(['message' => 'Lamaran berhasil dihapus.']);
    }

    /** Data hasil validasi; jika ada CV, simpan ke storage/app/public/cv. */
    private function dataDariRequest(LamaranRequest $request): array
    {
        $data = $request->safe()->only(['lowongan_id', 'deskripsi_lamaran']);

        if ($file = $request->file('cv_file')) {
            $data['cv_file'] = $file->store('cv', 'public');
            $data['nama_cv'] = mb_substr($file->getClientOriginalName(), -255);
        }

        return $data;
    }

    private function format(Lamaran $lamaran): array
    {
        return [
            'id' => $lamaran->id,
            'lowongan_id' => $lamaran->lowongan_id,
            'posisi' => $lamaran->lowongan->posisi,
            'perusahaan' => $lamaran->lowongan->perusahaan,
            'pelamar' => $lamaran->user->name,
            'deskripsi_lamaran' => $lamaran->deskripsi_lamaran,
            'nama_cv' => $lamaran->nama_cv,
            'cv_url' => $lamaran->cv_file ? asset('storage/'.$lamaran->cv_file) : null,
            'tanggal' => $lamaran->created_at->format('d-m-Y'),
        ];
    }
}
