<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRacelapRequest;
use App\Http\Requests\UpdateRacelapRequest;
use App\Http\Requests\UpdateRacelapStatusRequest;
use App\Http\Resources\RacelapResource;
use App\Http\Resources\RacelapProofImageResource;
use App\Models\Racelap;
use App\Models\RacelapProofImage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RacelapController extends Controller
{
    public function show($id, $rid)
    {
        $racelap = Racelap::with([
            "user",
            "car",
            "comments" => function ($query) {
                $query->with(['likes', 'dislikes'])
                    ->withCount(['likes', 'dislikes'])
                    ->orderBy('created_at', 'desc');
            },
            "comments.user",
            "comments.user.image"
        ])->findOrFail($rid);

        if ($racelap->circuit_id != $id) {
            abort(403);
        }

        return new RacelapResource($racelap);
    }

    public function getRacelap(int $id)
    {
        $racelap = Racelap::with([
            "user",
            "car",
            "circuit",
            "racelapWeather",
            "image"
        ])->findOrFail($id);

        return new RacelapResource($racelap);
    }


    public function store(StoreRacelapRequest $request)
    {
        $validated = $request->validated();

        unset($validated['image']);

        $racelap = Racelap::create($validated);

        if ($request->has('image.0.file') && $request->file('image.0.file')) {
            $imageFile = $request->file('image.0.file');

            $imageData = [
                'name' => $request->input('image.0.name'),
                'type' => $imageFile->getMimeType(),
                'image' => file_get_contents($imageFile),
            ];
            $racelap->image()->create($imageData);
        }

        return new RacelapResource($racelap->load("image"));
    }

    public function destroy($id)
    {
        $racelap = Racelap::findOrFail($id);
        if ($racelap->delete()) {
            return response()->noContent();
        } else {
            abort(500);
        }
    }

    public function update(UpdateRacelapRequest $request, $id)
    {
        $racelap = Racelap::findOrFail($id);
        $racelap->update($request->validated());
        return new RacelapResource($racelap);
    }

    public function updateStatus(UpdateRacelapStatusRequest $request, $id)
    {
        $racelap = Racelap::findOrFail($id);
        $racelap->update($request->validated());
        return new RacelapResource($racelap);
    }


    public function GetUserLaptimes(int $id)
    {
        $data = Racelap::with("user", 'circuit', 'car', "racelapWeather")->where('user_id', $id)->where('status', 'approved')->get();

        return RacelapResource::collection($data);
    }

    public function getUserPendingLaptimes(int $id)
    {
        $data = Racelap::with("user", 'circuit', 'car', "racelapWeather")
            ->where('user_id', $id)
            ->where('status', 'pending')
            ->get();

        return RacelapResource::collection($data);
    }

    public function destroyPending(int $id){
        $racelap = Racelap::findOrFail($id);
        Gate::authorize('deletePending', $racelap);
        return $racelap->delete() ? response()->noContent() : abort(500);

    }
}
