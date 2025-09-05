<?php

namespace App\Http\Controllers;

use App\Models\Attendee;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AttendeeController extends Controller
{
    public function index(Request $request, Event $event)
    {
        $perPage = (int) $request->query('per_page', 20);
        $attendees = $event->attendees()->paginate($perPage);
        return response()->json($attendees);
    }

    public function store(Request $request, Event $event)
    {
        $data = $request->only(['name','email']);
        $validator = Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors'=>$validator->errors()], 422);
        }

        return DB::transaction(function () use ($event, $data) {
            $lockedEvent = Event::where('id', $event->id)->lockForUpdate()->first();

            $exists = $lockedEvent->attendees()->where('email', $data['email'])->exists();
            if ($exists) {
                return response()->json(['message' => 'This email is already registered for the event.'], 409);
            }

            $registeredCount = $lockedEvent->attendees()->count();
            if ($registeredCount >= $lockedEvent->max_capacity) {
                return response()->json(['message' => 'Event is full (max capacity reached).'], 409);
            }

            $attendee = Attendee::create([
                'event_id' => $lockedEvent->id,
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            return response()->json($attendee, 201);
        });
    }
}
