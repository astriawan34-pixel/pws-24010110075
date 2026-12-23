<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;

class DistrictController extends Controller
{
    public function index()
    {
        return DistrictResource::collection(District::orderBy('code')->paginate(10));
    }

    public function byCity(City $city)
    {
        return DistrictResource::collection($city->districts()->orderBy('code')->paginate(10));
    }

    public function store(DistrictRequest $request)
    {
        $district = District::create($request->validated());

        return (new DistrictResource($district->load('city')))->response()->setStatusCode(201);
    }

    public function show(District $district)
    {
        return new DistrictResource($district->load('city'));
    }

    public function update(DistrictRequest $request, District $district)
    {
        $district->update($request->validated());

        return new DistrictResource($district->load('city'));
    }

    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }

    public function restore(int $id)
    {
        $district = District::onlyTrashed()->findOrFail($id);

        if (! $district->city) {
            return response()->json(['message' => 'City is deleted.'], 409);
        }

        $district->restore();

        return new DistrictResource($district->load('city'));
    }
}