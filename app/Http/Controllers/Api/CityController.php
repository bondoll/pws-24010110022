<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CityController extends Controller
{
    /**
     * Menampilkan daftar kota/kabupaten.
     *
     * Hak akses: semua peran terautentikasi (admin, operator, user).
     */
    #[QueryParameter('page', description: 'Nomor halaman paginasi.', type: 'int', example: 1)]
    public function index(Request $request)
    {
        $cities = City::query()->paginate(15);

        return CityResource::collection($cities);
    }

    /**
     * Menampilkan daftar kota/kabupaten berdasarkan provinsi.
     *
     * Hak akses: semua peran terautentikasi (admin, operator, user).
     */
    #[QueryParameter('page', description: 'Nomor halaman paginasi.', type: 'int', example: 1)]
    public function byProvince(Province $province)
    {
        $cities = $province->cities()->paginate(15);

        return CityResource::collection($cities);
    }

    /**
     * Menyimpan data kota/kabupaten baru.
     *
     * Hak akses: admin, operator.
     */
    public function store(CityRequest $request): JsonResponse
    {
        $city = City::create($request->validated());

        return (new CityResource($city))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Menampilkan detail kota/kabupaten.
     *
     * Hak akses: semua peran terautentikasi (admin, operator, user).
     */
    public function show(City $city)
    {
        return new CityResource($city);
    }

    /**
     * Memperbarui data kota/kabupaten.
     *
     * Hak akses: admin, operator.
     */
    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource($city);
    }

    /**
     * Menghapus data kota/kabupaten.
     *
     * Hak akses: admin, operator.
     */
    #[Response(409, 'Data kota/kabupaten tidak dapat dihapus karena masih memiliki relasi data aktif atau konflik.')]
    public function destroy(City $city)
    {
        if ($city->districts()->exists()) {
            return response()->json([
                'message' => 'Kota/kabupaten tidak dapat dihapus karena masih memiliki data kecamatan.',
            ], 409);
        }

        $city->delete();

        return response()->noContent();
    }

    /**
     * Memulihkan data kota/kabupaten yang terhapus.
     *
     * Hak akses: admin.
     */
    #[Response(404, 'Data kota/kabupaten tidak ditemukan.')]
    #[Response(409, 'Data kota/kabupaten tidak dalam status terhapus atau terjadi konflik pemulihan.')]
    public function restore(int|string $id)
    {
        $city = City::withTrashed()->find($id);

        if (! $city) {
            return response()->json([
                'message' => 'Data kota/kabupaten tidak ditemukan.',
            ], 404);
        }

        if (! $city->trashed()) {
            return response()->json([
                'message' => 'Data kota/kabupaten tidak dalam status terhapus.',
            ], 409);
        }

        $city->restore();

        return new CityResource($city);
    }
}