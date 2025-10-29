<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRacelapWeatherRequest;
use App\Http\Requests\UpdateRacelapWeatherRequest;
use App\Http\Resources\RacelapWeatherResource;
use App\Models\Racelap;
use App\Models\RacelapWeather;

class RacelapWeatherController extends Controller
{
    public function index()
    {
        return RacelapWeatherResource::collection(RacelapWeather::all());
    }
    /**
     * Display a listing of the resource.
     */
    /**
     * Display the RacelapWeather resource for a specific Racelap.
     */
    public function show($rid)
    {
        $racelap = Racelap::findOrFail($rid);

        $racelapWeather = $racelap->racelapWeather;

        if (!$racelapWeather) {
            return response()->json([
                'error' => 'RacelapWeather record not found for this Racelap.'
            ], 404);
        }

        return new RacelapWeatherResource($racelapWeather);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRacelapWeatherRequest $request)
    {
        $validatedData = $request->validated();

        $racelap = Racelap::findOrFail($validatedData['racelap_id']);

        if ($racelap->racelapWeather) {
            return response()->json([
                'error' => 'This Racelap already has a weather record.'
            ], 400);
        }

        $racelapWeather = RacelapWeather::create($validatedData);

        return response()->json([
            'message' => 'RacelapWeather created successfully.',
            'data' => new RacelapWeatherResource($racelapWeather)
        ], 201);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RacelapWeather $racelapWeather)
    {
        //
    }

    /**
     * Update the first (and only) RacelapWeather resource.
     */
    /**
     * Update the specified RacelapWeather resource.
     */
    public function update(UpdateRacelapWeatherRequest $request, $wid)
    {
        $racelapWeather = RacelapWeather::findOrFail($wid);

        if (!$racelapWeather) {
            return response()->json([
                'error' => 'RacelapWeather record not found.'
            ], 404);
        }

        $validatedData = $request->validated();

        $racelapWeather->update($validatedData);

        return response()->json([
            'message' => 'RacelapWeather updated successfully.',
            'data' => new RacelapWeatherResource($racelapWeather)
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RacelapWeather $racelapWeather)
    {
        //
    }
}
