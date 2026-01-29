@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Manage Rooms</h5>
        <!-- Add Button -->
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addRoomModal">
            + Add Room
        </button>
    </div>

    <div class="card-body">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Room No</th>
                    <th>Type</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th width="160">Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($rooms as $room)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $room->room_number }}</td>
                    <td>{{ $room->type }}</td>
                    <td>${{ $room->price }}</td>
                    <td>
                        <span class="badge {{ $room->status=='available'?'bg-success':'bg-danger' }}">
                            {{ ucfirst($room->status) }}
                        </span>
                    </td>
                    <td>
                        <!-- Edit Button -->
                        <button class="btn btn-warning btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#editRoomModal{{ $room->id }}">
                            Edit
                        </button>

                        <form action="{{ route('rooms.destroy',$room->id) }}"
                              method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this room?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>

                <!-- ===== EDIT MODAL ===== -->
                <div class="modal fade" id="editRoomModal{{ $room->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('rooms.update',$room->id) }}">
                                @csrf @method('PUT')

                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Room</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label>Room Number</label>
                                        <input type="text" name="room_number"
                                               value="{{ $room->room_number }}"
                                               class="form-control" required>
                                    </div>

                                    <div class="mb-3">
                                        <label>Type</label>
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
                                </div>

                                <div class="modal-footer">
                                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- ===== END EDIT MODAL ===== -->

            @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- ===== ADD MODAL ===== -->
<div class="modal fade" id="addRoomModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('rooms.store') }}">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add Room</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Room Number</label>
                        <input type="text" name="room_number" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Type</label>
                        <select name="room_type" class="form-control" required>
                            <option value="">Select</option>
                            <option>Single</option>
                            <option>Double</option>
                            <option>Deluxe</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Price</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- ===== END ADD MODAL ===== -->

@endsection
