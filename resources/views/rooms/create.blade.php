@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Add Room</div>

    <div class="card-body">
        <form method="POST" action="{{ route('rooms.store') }}">
            @csrf

            <div class="mb-3">
                <label>Room Number</label>
                <input type="text" name="room_number" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Room Type</label>
                <select name="type" class="form-control" required>
                    <option value="">Select Type</option>
                    <option>Single</option>
                    <option>Double</option>
                    <option>Deluxe</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Price</label>
                <input type="number" name="price" class="form-control" required>
            </div>

            <button class="btn btn-success">Save Room</button>
        </form>
    </div>
</div>
@endsection
