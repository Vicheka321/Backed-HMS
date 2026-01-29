<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /* ================= AVAILABLE ROOMS ================= */
    public function available(Request $request)
    {
        $request->validate([
            'check_in'  => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'room_type' => 'required'
        ]);

        $rooms = Room::where('room_type', ucfirst($request->room_type))
            ->where('status','available')
            ->whereNotIn('id', function ($q) use ($request) {
                $q->select('room_id')
                  ->from('bookings')
                  ->whereIn('status',['booked','checked_in'])
                  ->where(function ($query) use ($request) {
                      $query->whereBetween('check_in', [$request->check_in,$request->check_out])
                            ->orWhereBetween('check_out', [$request->check_in,$request->check_out])
                            ->orWhere(function ($q2) use ($request) {
                                $q2->where('check_in','<=',$request->check_in)
                                   ->where('check_out','>=',$request->check_out);
                            });
                  });
            })
            ->get();
        return response()->json($rooms);

        
    }

    public function index()
    {
        $rooms = Room::latest()->get();
        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $request->validate([
            'room_number' => 'required|unique:rooms',
            'room_type'   => 'required',        // ✅ FIX
            'price'       => 'required|numeric',
        ]);

        Room::create([
            'room_number' => $request->room_number,
            'room_type'   => ucfirst($request->room_type), // ✅ FIX
            'price'       => $request->price,
            'status'      => 'available',
        ]);

        return redirect()->route('rooms.index')
            ->with('success', 'Room added successfully');
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'));
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, Room $room)
    {
        $request->validate([
            'room_number' => 'required|unique:rooms,room_number,' . $room->id,
            'room_type'   => 'required',       // ✅ FIX
            'price'       => 'required|numeric',
            'status'      => 'required',
        ]);

        $room->update([
            'room_number' => $request->room_number,
            'room_type'   => ucfirst($request->room_type), // ✅ FIX
            'price'       => $request->price,
            'status'      => $request->status,
        ]);

        return redirect()->route('rooms.index')
            ->with('success', 'Room updated successfully');
    }

    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()->route('rooms.index')
            ->with('success', 'Room deleted successfully');
    }
}
