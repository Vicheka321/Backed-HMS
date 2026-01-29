@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Bookings</h5>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                + Add Booking
            </button>
        </div>

        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- SEARCH --}}
            <form class="mb-3">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                    placeholder="Search by phone or room number">
            </form>

            {{-- TABLE --}}
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Room</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Total</th>
                        <th>Deposit</th>
                        <th>Remaining</th>
                        <th>Status</th>
                        <th width="180">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($bookings as $booking)
                        @php
                            $remaining = $booking->total_amount - $booking->deposit;
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $booking->customer->name }}</td>
                            <td>{{ $booking->customer->phone }}</td>
                            <td>{{ $booking->room->room_number }}</td>
                            <td>{{ $booking->check_in }}</td>
                            <td>{{ $booking->check_out }}</td>
                            <td>${{ $booking->total_amount }}</td>
                            <td>${{ $booking->deposit }}</td>
                            <td class="text-danger">${{ $remaining }}</td>
                            <td>
                                <span
                                    class="badge
                            {{ $booking->status == 'booked'
                                ? 'bg-warning'
                                : ($booking->status == 'checked_in'
                                    ? 'bg-primary'
                                    : 'bg-success') }}">
                                    {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                </span>
                            </td>

                            <td>
                                {{-- CHECK IN --}}
                                @if ($booking->status == 'booked')
                                    <form method="POST" action="{{ route('bookings.checkin', $booking->id) }}"
                                        class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-primary">Check In</button>
                                    </form>
                                @endif

                                {{-- CHECK OUT --}}
                                @if ($booking->status == 'checked_in')
                                    @if ($remaining > 0)
                                        <button class="btn btn-sm btn-success" data-bs-toggle="modal"
                                            data-bs-target="#checkoutModal{{ $booking->id }}">
                                            Check Out
                                        </button>
                                    @else
                                        <form method="POST" action="{{ route('bookings.checkout', $booking->id) }}"
                                            class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-success">Check Out</button>
                                        </form>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted">
                                No bookings found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ================= CHECKOUT PAYMENT MODALS ================= --}}
    @foreach ($bookings as $booking)
        @php
            $remaining = $booking->total_amount - $booking->deposit;
        @endphp

        @if ($booking->status == 'checked_in' && $remaining > 0)
            <div class="modal fade" id="checkoutModal{{ $booking->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <form method="POST" action="{{ route('bookings.checkout.pay', $booking->id) }}">
                            @csrf

                            <div class="modal-header">
                                <h5 class="modal-title">Checkout Payment</h5>
                                <button class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <p>
                                    <strong>Total:</strong> ${{ $booking->total_amount }} <br>
                                    <strong>Deposit:</strong> ${{ $booking->deposit }} <br>
                                    <strong class="text-danger">
                                        Remaining: ${{ $remaining }}
                                    </strong>
                                </p>

                                <div class="mb-3">
                                    <label>Pay Amount</label>
                                    <input type="number" name="amount" class="form-control" value="{{ $remaining }}"
                                        min="{{ $remaining }}" required>
                                    <small class="text-muted">
                                        Must pay full remaining amount
                                    </small>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" data-bs-dismiss="modal">
                                    Cancel
                                </button>
                                <button class="btn btn-success">
                                    Pay & Check Out
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        @endif
    @endforeach

    {{-- ================= ADD BOOKING MODAL ================= --}}
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <form method="POST" action="{{ route('bookings.store') }}">
                    @csrf

                    <div class="modal-header">
                        <h5>Add Booking</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body row g-3">
                        <div class="col-md-6">
                            <label>Customer Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label>Room Type</label>
                            <select id="roomType" name="room_type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="Single">Single</option>
                                <option value="Double">Double</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="booked">Booked</option>
                                <option value="checked_in">Checked In</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label>Check In</label>
                            <input type="date" id="check_in" name="check_in" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label>Check Out</label>
                            <input type="date" id="check_out" name="check_out" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label>Available Rooms</label>
                            <select name="room_id" id="roomSelect" class="form-control" required>
                                <option value="">Select Room</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label>Total Amount</label>
                            <input type="number" id="totalAmount" name="total_amount" class="form-control" readonly>
                        </div>

                        <div class="col-md-6">
                            <label>Deposit</label>
                            <input type="number" id="deposit" name="deposit" class="form-control">
                            <small class="text-danger d-none" id="depositError">
                                Deposit cannot exceed total amount
                            </small>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button class="btn btn-success">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ================= SCRIPT ================= --}}
    <script>
        const checkIn = document.getElementById('check_in');
        const checkOut = document.getElementById('check_out');
        const roomType = document.getElementById('roomType');
        const roomSel = document.getElementById('roomSelect');
        const total = document.getElementById('totalAmount');
        const deposit = document.getElementById('deposit');
        const error = document.getElementById('depositError');

        function loadRooms() {
            if (!checkIn.value || !checkOut.value || !roomType.value) return;

            if (new Date(checkOut.value) <= new Date(checkIn.value)) {
                roomSel.innerHTML = '<option value="">Invalid date range</option>';
                return;
            }

            fetch(
                    `{{ route('rooms.available') }}?check_in=${checkIn.value}&check_out=${checkOut.value}&room_type=${roomType.value}`
                    )
                .then(res => res.json())
                .then(rooms => {
                    roomSel.innerHTML = '<option value="">Select Room</option>';
                    if (!rooms.length) {
                        roomSel.innerHTML = '<option value="">No rooms available</option>';
                        return;
                    }
                    rooms.forEach(room => {
                        roomSel.innerHTML += `
                    <option value="${room.id}" data-price="${room.price}">
                        Room ${room.room_number} - $${room.price}/night
                    </option>`;
                    });
                });
        }

        function calculateTotal() {
            if (!roomSel.value) return;
            const nights = (new Date(checkOut.value) - new Date(checkIn.value)) / 86400000;
            if (nights <= 0) return total.value = 0;
            const price = Number(roomSel.selectedOptions[0].dataset.price);
            total.value = nights * price;
        }

        roomType.addEventListener('change', loadRooms);
        checkIn.addEventListener('change', loadRooms);
        checkOut.addEventListener('change', loadRooms);
        roomSel.addEventListener('change', calculateTotal);

        deposit.addEventListener('input', () => {
            if (+deposit.value > +total.value) {
                error.classList.remove('d-none');
                deposit.value = total.value;
            } else {
                error.classList.add('d-none');
            }
        });
    </script>
@endsection
