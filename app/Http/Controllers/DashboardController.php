<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{


    public function index(Request $request)
    {
        // DATE RANGE
        if ($request->range === '7days') {
            $from = now()->subDays(6)->startOfDay();
            $to   = now()->endOfDay();
        } elseif ($request->range === 'month') {
            $from = now()->subMonth()->startOfDay();
            $to   = now()->endOfDay();
        } else {
            $from = $request->from ? Carbon::parse($request->from)->startOfDay() : now()->startOfMonth();
            $to   = $request->to ? Carbon::parse($request->to)->endOfDay() : now()->endOfDay();
        }
    
        // KPIs
        $totalRooms      = Room::count();
        $reservations    = Booking::whereBetween('check_in', [$from, $to])->count();
        $checkedIn       = Booking::where('status','checked_in')->count();
        $bookedRooms     = Booking::where('status','booked')->count();
        $availableRooms  = Room::where('status','available')->count();
        $staffs          = User::count();
    
        $totalEarning = Payment::where('status','paid')
            ->whereBetween('payment_date', [$from, $to])
            ->sum('amount');
    
        $pendingAmount = Booking::sum(DB::raw('total_amount - deposit'));
        $pendingPayments = Booking::whereRaw('total_amount > deposit')->count();
    
        /**
         * 🔥 DAY BY DAY EARNINGS + BOOKINGS
         */
        $chartData = Payment::select(
                DB::raw('DATE(payment_date) as day'),
                DB::raw('SUM(amount) as earnings'),
                DB::raw('COUNT(id) as bookings')
            )
            ->where('status','paid')
            ->whereBetween('payment_date', [$from, $to])
            ->groupBy('day')
            ->orderBy('day')
            ->get();
    
        return view('dashboard.index', compact(
            'totalRooms',
            'reservations',
            'checkedIn',
            'bookedRooms',
            'availableRooms',
            'staffs',
            'totalEarning',
            'pendingAmount',
            'pendingPayments',
            'chartData'
        ))->with('range', $request->range);
    }
    
}
