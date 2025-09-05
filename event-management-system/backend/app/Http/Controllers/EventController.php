<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::where('end_time', '>=', now())->orderBy('start_time')->get();
        return response()->json($events);
    }

    public function store(Request $request)
    {
        $data = $request->only(['name','location','start_time','end_time','max_capacity']);
        $validator = Validator::make($data, [
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'max_capacity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors'=>$validator->errors()], 422);
        }

        $event = Event::create($data);
        return response()->json($event, 201);
    }
}
