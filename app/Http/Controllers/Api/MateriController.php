<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreMateriRequest;
use App\Http\Requests\Api\UpdateMateriRequest;
use App\Models\Materi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MateriController extends Controller
{
    // GET /api/materies — semua materi (publik)
    public function index(): JsonResponse
    {
        $materies = Materi::with('user:id,name,role')
                          ->latest()
                          ->get();
        return response()->json($materies);
    }

    // GET /api/materies/{id} — satu materi (publik)
    public function show(int $id): JsonResponse
    {
        return response()->json($this->findMateri($id));
    }

    // POST /api/materies — tambah materi (wajib login)
    public function store(StoreMateriRequest $request): JsonResponse
    {
        $data = $request->safe()->only(['judul', 'mapel', 'deskripsi', 'kelas']);

        if ($request->hasFile('cover')) {
            $data = array_merge($data, $this->storeCover($request->file('cover')));
        }

        $materi = $request->user()->materies()->create($data);
        return response()->json($materi, 201);
    }

    // POST /api/materies/{id}  dengan _method=PATCH — ubah materi (wajib login, hanya pemilik)
    // PATCH /api/materies/{id} — ubah materi tanpa file
    public function update(UpdateMateriRequest $request, int $id): JsonResponse
    {
        $materi = $this->findOwnedMateri($request, $id);
        $data   = $request->safe()->only(['judul', 'mapel', 'deskripsi', 'kelas']);

        if ($request->hasFile('cover')) {
            $this->deleteCover($materi);
            $data = array_merge($data, $this->storeCover($request->file('cover')));
        } elseif ($request->boolean('remove_cover')) {
            $this->deleteCover($materi);
            $data['cover_path'] = null;
            $data['cover_name'] = null;
        }

        $materi->update($data);
        return response()->json($materi->fresh());
    }

    // DELETE /api/materies/{id} — hapus materi (wajib login, hanya pemilik)
    public function destroy(Request $request, int $id): JsonResponse
    {
        $materi = $this->findOwnedMateri($request, $id);
        $this->deleteCover($materi);
        $materi->delete();
        return response()->json(['message' => 'Materi berhasil dihapus']);
    }

    // GET /api/materies/{id}/cover — buka cover (publik)
    public function cover(int $id): StreamedResponse
    {
        $materi = $this->findMateri($id);

        if (! $materi->cover_path || ! Storage::disk('local')->exists($materi->cover_path)) {
            abort(404, 'Cover tidak ditemukan');
        }

        return Storage::disk('local')->response(
            $materi->cover_path,
            $materi->cover_name,
            [],
            'inline'
        );
    }

    // ── Helper: cari materi, 404 jika tidak ada ──────────────────────────
    private function findMateri(int $id): Materi
    {
        $materi = Materi::find($id);
        if (! $materi) {
            abort(404, 'Materi tidak ditemukan');
        }
        return $materi;
    }

    // ── Helper: cari materi milik user, 403 jika bukan pemilik ───────────
    private function findOwnedMateri(Request $request, int $id): Materi
    {
        $materi = $this->findMateri($id);
        if ($materi->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah materi ini');
        }
        return $materi;
    }

    // ── Helper: simpan cover ke storage ──────────────────────────────────
    private function storeCover(UploadedFile $file): array
    {
        return [
            'cover_path' => $file->store('materies', 'local'),
            'cover_name' => $file->getClientOriginalName(),
        ];
    }

    // ── Helper: hapus cover lama ──────────────────────────────────────────
    private function deleteCover(Materi $materi): void
    {
        if ($materi->cover_path) {
            Storage::disk('local')->delete($materi->cover_path);
        }
    }
}
