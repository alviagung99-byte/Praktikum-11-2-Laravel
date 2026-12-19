<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreNilaiRequest;
use App\Http\Requests\Api\UpdateNilaiRequest;
use App\Models\NilaiSiswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NilaiSiswaController extends Controller
{
    // GET /api/nilai — semua nilai (wajib login)
    public function index(): JsonResponse
    {
        $nilai = NilaiSiswa::with(['materi:id,judul,mapel,kelas', 'user:id,name'])
                           ->latest()
                           ->get();
        return response()->json($nilai);
    }

    // GET /api/nilai/{id} — satu nilai (wajib login)
    public function show(int $id): JsonResponse
    {
        return response()->json(
            $this->findNilai($id)->load(['materi:id,judul,mapel,kelas', 'user:id,name'])
        );
    }

    // POST /api/nilai — tambah nilai (wajib login)
    public function store(StoreNilaiRequest $request): JsonResponse
    {
        // Cek apakah nilai untuk siswa + materi ini sudah ada
        $exists = NilaiSiswa::where('materi_id', $request->materi_id)
                             ->where('user_id', $request->user_id)
                             ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Nilai untuk siswa ini pada materi tersebut sudah ada',
            ], 409);
        }

        $nilai = NilaiSiswa::create($request->validated());
        return response()->json($nilai->load(['materi:id,judul', 'user:id,name']), 201);
    }

    // PATCH /api/nilai/{id} — ubah nilai (wajib login, hanya yang input)
    public function update(UpdateNilaiRequest $request, int $id): JsonResponse
    {
        $nilai = $this->findOwnedNilai($request, $id);
        $nilai->update($request->validated());
        return response()->json($nilai->fresh()->load(['materi:id,judul', 'user:id,name']));
    }

    // DELETE /api/nilai/{id} — hapus nilai (wajib login, hanya yang input)
    public function destroy(Request $request, int $id): JsonResponse
    {
        $this->findOwnedNilai($request, $id)->delete();
        return response()->json(['message' => 'Nilai berhasil dihapus']);
    }

    // ── Helper: cari nilai, 404 jika tidak ada ───────────────────────────
    private function findNilai(int $id): NilaiSiswa
    {
        $nilai = NilaiSiswa::find($id);
        if (! $nilai) {
            abort(404, 'Data nilai tidak ditemukan');
        }
        return $nilai;
    }

    // ── Helper: hanya guru/staff yang menginput yang boleh mengubah ──────
    private function findOwnedNilai(Request $request, int $id): NilaiSiswa
    {
        $nilai = $this->findNilai($id);

        // Cek kepemilikan: guru hanya boleh ubah nilai yang dia input
        // (dengan mencocokkan user_id materi, bukan user_id siswa)
        $materi = $nilai->materi;
        if ($materi && $materi->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah nilai ini');
        }

        return $nilai;
    }
}
