<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CityController extends Controller
{
    public function index()
    {
        return CityResource::collection(
            City::with('province')
                ->orderBy('code')
                ->paginate(10)
        );
    }

    public function citiesByProvince(Province $province)
    {
        return CityResource::collection(
            $province->cities()
                ->with('province')
                ->orderBy('code')
                ->paginate(10)
        );
    }

    public function show(City $city)
    {
        return new CityResource($city->load('province'));
    }

    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return (new CityResource($city->load('province')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource($city->load('province'));
    }

    public function destroy(City $city)
    {
        abort_if(
            $city->districts()->exists(),
            409,
            'City still has districts.'
        );

        $city->delete();

        return response()->noContent();
    }


        public function restore($id)
    {
    $city = City::onlyTrashed()->findOrFail($id);

    if ($city->province()->withTrashed()->first()?->trashed()) {
        return response()->json([
            'message' => 'Province is deleted.'
        ], 409);
    }

    $city->restore();

    return new CityResource($city->load('province'));
    }

}
