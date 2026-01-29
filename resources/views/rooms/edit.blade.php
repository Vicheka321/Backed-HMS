@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Edit Room</div>

    <div class="card-body">
        <form method="POST" action="{{ route('rooms.update',$room->id) }}">
            @csrf @method('PUT')

            <div class="mb-3">
                <label>Room Number</label>
                <input type="text" name="room_number"
                       value="{{ $room->room_number }}"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Room Type</label>
                <select name="type" class="form-control">
                    <option {{ $room->type=='Single'?'selected':'' }}>Single</option>
                    <option {{ $room->type=='Double'?'selected':'' }}>Double</option>
                    <option {{ $room->type=='Deluxe'?'selected':'' }}>Deluxe</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Price</label>
                <input type="number" name="price"
                       value="{{ $room->price }}"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="available" {{ $room->status=='available'?'selected':'' }}>
                        Available
                    </option>
                    <option value="booked" {{ $room->status=='booked'?'selected':'' }}>
                        Booked
                    </option>
                </select>
            </div>

            <button class="btn btn-primary">Update Room</button>
        </form>
    </div>
</div>
@endsection
