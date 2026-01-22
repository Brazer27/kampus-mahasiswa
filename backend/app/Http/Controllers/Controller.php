<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMahasiswaRequest;
use App\Http\Requests\UpdateMahasiswaRequest;
use App\Http\Resources\MahasiswaResource;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of mahasiswa with filters, search, and pagination.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Mahasiswa::query();

            // Search (q parameter)
            if ($request->has('q') && $request->q) {
                $query->search($request->q);
            }

            // Filter by prodi
            if ($request->has('prodi') && $request->prodi) {
                $query->filterProdi($request->prodi);
            }

            // Filter by status
            if ($request->has('status') && $request->status) {
                $query->filterStatus($request->status);
            }

            // Filter by angkatan
            if ($request->has('angkatan') && $request->angkatan) {
                $query->filterAngkatan($request->angkatan);
            }

            // Sorting
            $sortBy = $request->input('sortBy', 'created_at');
            $sortDir = $request->input('sortDir', 'desc');
            
            // Validasi sortBy untuk mencegah SQL injection
            $allowedSorts = ['id', 'nim', 'nama', 'email', 'prodi', 'angkatan', 'status', 'created_at'];
            if (!in_array($sortBy, $allowedSorts)) {
                $sortBy = 'created_at';
            }
            
            // Validasi sortDir
            $sortDir = strtolower($sortDir) === 'asc' ? 'asc' : 'desc';
            
            $query->orderBy($sortBy, $sortDir);

            // Pagination
            $perPage = $request->input('per_page', 10);
            $perPage = min(max((int)$perPage, 1), 100);

            $mahasiswas = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Data mahasiswa berhasil diambil',
                'data' => MahasiswaResource::collection($mahasiswas),
                'meta' => [
                    'current_page' => $mahasiswas->currentPage(),
                    'from' => $mahasiswas->firstItem(),
                    'last_page' => $mahasiswas->lastPage(),
                    'per_page' => $mahasiswas->perPage(),
                    'to' => $mahasiswas->lastItem(),
                    'total' => $mahasiswas->total(),
                ],
                'links' => [
                    'first' => $mahasiswas->url(1),
                    'last' => $mahasiswas->url($mahasiswas->lastPage()),
                    'prev' => $mahasiswas->previousPageUrl(),
                    'next' => $mahasiswas->nextPageUrl(),
                ],
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error fetching mahasiswa: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data',
                'errors' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Store a newly created mahasiswa.
     */
    public function store(StoreMahasiswaRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            $mahasiswa = Mahasiswa::create($request->validated());

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Mahasiswa berhasil ditambahkan',
                'data' => new MahasiswaResource($mahasiswa),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating mahasiswa: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menambahkan mahasiswa',
                'errors' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Display the specified mahasiswa.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $mahasiswa = Mahasiswa::findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Detail mahasiswa berhasil diambil',
                'data' => new MahasiswaResource($mahasiswa),
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Mahasiswa tidak ditemukan',
            ], 404);

        } catch (\Exception $e) {
            Log::error('Error fetching mahasiswa detail: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil detail mahasiswa',
                'errors' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Update the specified mahasiswa.
     */
    public function update(UpdateMahasiswaRequest $request, string $id): JsonResponse
    {
        try {
            DB::beginTransaction();

            $mahasiswa = Mahasiswa::findOrFail($id);
            $mahasiswa->update($request->validated());

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Mahasiswa berhasil diperbarui',
                'data' => new MahasiswaResource($mahasiswa->fresh()),
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Mahasiswa tidak ditemukan',
            ], 404);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating mahasiswa: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui mahasiswa',
                'errors' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Remove the specified mahasiswa (soft delete).
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            DB::beginTransaction();

            $mahasiswa = Mahasiswa::findOrFail($id);
            $mahasiswa->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Mahasiswa berhasil dihapus',
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Mahasiswa tidak ditemukan',
            ], 404);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting mahasiswa: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus mahasiswa',
                'errors' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}