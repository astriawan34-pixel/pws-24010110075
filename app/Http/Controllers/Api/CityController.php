<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;

class CityController extends Controller
{
    public function index()
    {
        return CityResource::collection(City::orderBy('code')->paginate(10));
    }

    public function byProvince(Province $province)
    {
        return CityResource::collection($province->cities()->orderBy('code')->paginate(10));
    }

    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return (new CityResource($city->load('province')))->response()->setStatusCode(201);
    }

    public function show(City $city)
    {
        return new CityResource($city->load('province'));
    }

    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource($city->load('province'));
    }

    public function destroy(City $city)
    {
        if ($city->districts()->exists()) {
            return response()->json(['message' => 'City still has districts.'], 409);
        }

        $city->delete();

        return response()->noContent();
    }

    public function restore(int $id)
    {
        // 404 jika id tidak ada atau datanya tidak sedang terhapus
        $city = City::onlyTrashed()->findOrFail($id);

        // Relasi mengabaikan data terhapus, jadi null berarti provinsinya terhapus
        if (! $city->province) {
            return response()->json(['message' => 'Province is deleted.'], 409);
        }

        $city->restore();

        return new CityResource($city->load('province'));
    }
}