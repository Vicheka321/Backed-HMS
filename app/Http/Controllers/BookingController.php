<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Room;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['customer', 'room'])->latest()->get();
        return view('bookings.index', compact('bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'room_id'    => 'required',
            'check_in'   => 'required|date',
            'check_out'  => 'required|date|after:check_in',
            'deposit'    => 'nullable|numeric|min:0'
        ]);

        $room = Room::findOrFail($request->room_id);

        $nights = Carbon::parse($request->check_in)
            ->diffInDays(Carbon::parse($request->check_out));

        $total = $nights * $room->price;

        if ($request->deposit > $total) {
            return back()->withErrors([
                'deposit' => 'Deposit cannot exceed total'
            ]);
        }

        $customer = Customer::firstOrCreate(
            ['phone' => $request->phone],
            ['name' => $request->name]
        );
        $booking = Booking::create([
            'customer_id' => $customer->id,
            'room_id'     => $room->id,
            'check_in'    => $request->check_in,
            'check_out'   => $request->check_out,
            'total_amount' => $total,
            'deposit'     => $request->deposit ?? 0,
            'status'      => 'booked'
        ]);
        $deposit = $request->deposit ?? 0;
        $total   = $total; // calculated total amount

        $paymentStatus = $deposit >= $total ? 'paid' : 'pending';

        if ($deposit > 0) {
            Payment::create([
                'booking_id'   => $booking->id,
                'amount'       => $deposit,
                'status'       => $paymentStatus,
                'payment_date' => now(),
            ]);
        }

        return redirect()->route('bookings.index')
            ->with('success', 'Booking created');
    }


    public function checkIn(Booking $booking)
    {
        if ($booking->status !== 'booked') {
            return back()->withErrors([
                'error' => 'Only booked reservations can be checked in.'
            ]);
        }

        $booking->update(['status' => 'checked_in']);
        $booking->room->update(['status' => 'occupied']);

        return redirect()->route('bookings.index')
            ->with('success', 'Customer checked in.');
    }

    public function checkOut(Booking $booking)
    {
        if ($booking->status !== 'checked_in') {
            return back()->withErrors([
                'error' => 'Only checked-in reservations can be checked out.'
            ]);
        }

        $booking->update(['status' => 'checked_out']);
        $booking->room->update(['status' => 'available']);

        return redirect()->route('bookings.index')
            ->with('success', 'Customer checked out.');
    }

    public function checkoutPay(Request $request, Booking $booking)
    {
        $remaining = $booking->total_amount - $booking->deposit;

        $request->validate([
            'amount' => ['required', 'numeric', 'min:' . $remaining],
        ]);

    
        $payment = Payment::where('booking_id', $booking->id)->first();

        if ($payment) {
      
            $payment->update([
                'amount'       => $payment->amount + $request->amount,
                'status'       => 'paid',
                'payment_date' => now(),
            ]);
        } else {

            Payment::create([
                'booking_id'   => $booking->id,
                'amount'       => $request->amount,
                'status'       => 'paid',
                'payment_date' => now(),
            ]);
        }

        $booking->update([
            'deposit' => $booking->total_amount,
            'status'  => 'checked_out',
        ]);

        $booking->room->update([
            'status' => 'available',
        ]);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Payment completed & checked out successfully');
    }
}
