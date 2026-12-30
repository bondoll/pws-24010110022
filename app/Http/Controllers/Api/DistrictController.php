<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    /**
     * Menampilkan daftar kecamatan.
     *
     * Hak akses: semua peran terautentikasi (admin, operator, user).
     */
    #[QueryParameter('page', description: 'Nomor halaman paginasi.', type: 'int', example: 1)]
    public function index(Request $request)
    {
        $districts = District::query()->paginate(15);

        return DistrictResource::collection($districts);
    }

    /**
     * Menampilkan daftar kecamatan berdasarkan kota/kabupaten.
     *
     * Hak akses: semua peran terautentikasi (admin, operator, user).
     */
    #[QueryParameter('page', description: 'Nomor halaman paginasi.', type: 'int', example: 1)]
    public function byCity(City $city)
    {
        $districts = $city->districts()->paginate(15);

        return DistrictResource::collection($districts);
    }

    /**
     * Menyimpan data kecamatan baru.
     *
     * Hak akses: admin, operator.
     */
    public function store(DistrictRequest $request): JsonResponse
    {
        $district = District::create($request->validated());

        return (new DistrictResource($district))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Menampilkan detail kecamatan.
     *
     * Hak akses: semua peran terautentikasi (admin, operator, user).
     */
    public function show(District $district)
    {
        return new DistrictResource($district);
    }

    /**
     * Memperbarui data kecamatan.
     *
     * Hak akses: admin, operator.
     */
    public function update(DistrictRequest $request, District $district)
    {
        $district->update($request->validated());

        return new DistrictResource($district);
    }

    /**
     * Menghapus data kecamatan.
     *
     * Hak akses: admin, operator.
     */
    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }

    /**
     * Memulihkan data kecamatan yang terhapus.
     *
     * Hak akses: admin.
     */
    #[Response(404, 'Data kecamatan tidak ditemukan.')]
    #[Response(409, 'Data kecamatan tidak dalam status terhapus atau terjadi konflik pemulihan.')]
    public function restore(int|string $id)
    {
        $district = District::withTrashed()->find($id);

        if (! $district) {
            return response()->json([
                'message' => 'Data kecamatan tidak ditemukan.',
            ], 404);
        }

        if (! $district->trashed()) {
            return response()->json([
                'message' => 'Data kecamatan tidak dalam status terhapus.',
            ], 409);
        }

        $district->restore();

        return new DistrictResource($district);
    }
}