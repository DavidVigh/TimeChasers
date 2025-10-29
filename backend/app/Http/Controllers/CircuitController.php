<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCircuitRequest;
use App\Http\Requests\UpdateCircuitRequest;
use App\Http\Resources\CircuitResource;
use App\Models\Circuit;
use Illuminate\Http\Request;

class CircuitController extends Controller
{
    public function index(Request $request){
        $circuit = Circuit::query();

        if($request->has("id") && $request->input("id") != null){
            $circuit = $circuit->where("id", $request->id);
        }
        if($request->has("name") && $request->input("name") != null){
            $circuit = $circuit->where("name", "like", "%".$request->name."%");
        }
        if($request->has("country") && $request->input("country") != null){
            $circuit = $circuit->where("country", "like", "%".$request->country."%");
        }
        if($request->has("min_length") && $request->input("min_length") != null){
            $circuit = $circuit->where("length", ">=", $request->min_length);
        }
        if($request->has("max_length") && $request->input("max_length") != null){
            $circuit = $circuit->where("length", "<=", $request->max_length);
        }
        if($request->has("min_opening_date") && $request->input("min_opening_date") != null){
            $circuit = $circuit->where("opening_date", ">=", $request->min_opening_date);
        }
        if($request->has("max_opening_date") && $request->input("max_opening_date") != null){
            $circuit = $circuit->where("opening_date", "<=", $request->max_opening_date);
        }

        if($request->has("sort_by") && $request->input("sort_by") && in_array($request->sort_by, ["name", "length", "country", "opening_date"]) != null && ($request->input("sort_order") == "asc" || $request->input("sort_order") == "desc")){
            $circuit = $circuit->orderBy($request->sort_by, $request->sort_order);

        }

        return CircuitResource::collection($circuit->get());
    }

    public function getAllCircuitsWithRacelaps(Request $request){
        $r = Circuit::query()->with(['racelaps', 'racelaps.user']);
        if($request->query('status') == "pending"){
            $r->whereHas('racelaps', function($query){
                $query->where('status', 'pending');
            });
        }

        return CircuitResource::collection($r->get());
    }

    public function show(Request $request, int $id)
    {
        $circuit = Circuit::with(['racelaps' => function ($query) use ($request) {
            $query->where('status', 'approved');
            if ($request->has("driver") && $request->input("driver") != null) {
                $query->whereHas('user', function ($q) use ($request) {
                    $q->where('name', 'LIKE', '%'.$request->driver.'%');
                });
            }

            if ($request->has("min_time") && $request->input("min_time") != null) {
                $query->where('time', '>=', $request->min_time);
            }
            if ($request->has("max_time") && $request->input("max_time") != null) {
                $query->where('time', '<=', $request->max_time);
            }

            if ($request->has("min_date") && $request->input("min_date") != null) {
                $query->where('date', '>=', $request->min_date);
            }
            if ($request->has("max_date") && $request->input("max_date") != null) {
                $query->where('date', '<=', $request->max_date);
            }
            if($request->has("sort_by") && $request->input("sort_by") && in_array($request->sort_by, ["driver", "time", "date"]) != null && ($request->input("sort_order") == "asc" || $request->input("sort_order") == "desc")){
                if($request->sort_by == "driver"){
                    $query->select('racelaps.*')
                    ->join('users', 'racelaps.user_id', '=', 'users.id')
                    ->orderBy('users.name', $request->sort_order);
                } else {
                    $query->orderBy($request->sort_by, $request->sort_order);
                }
            }
            $query->with('user');
        }])->findOrFail($id);

        return new CircuitResource($circuit);
    }

    public function store(StoreCircuitRequest $request){

        $validated = $request->validated();
        $circuit = Circuit::create($validated);
        return new CircuitResource($circuit);
    }

    public function update(UpdateCircuitRequest $request, $id){
        $circuit = Circuit::findOrFail($id);
        $validated = $request->validated();
        $circuit->update($validated);
        return new CircuitResource($circuit);

    }

    public function destroy($id){
        return Circuit::findOrFail($id)->delete() ? response()->noContent() : abort(500);
    }
}
