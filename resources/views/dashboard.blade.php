@extends('layouts.app')

@section('content')

<h4 class="mb-4">Dashboard</h4>

<div class="row g-3">
    <x-stat icon="bi-house-door" title="TOTAL ROOMS" :value="$totalRooms"/>
    <x-stat icon="bi-bookmark" title="RESERVATIONS" :value="$reservations"/>
    <x-stat icon="bi-people" title="STAFFS" :value="$staffs"/>
    <x-stat icon="bi-chat-left-text" title="COMPLAINTS" :value="$complaints"/>

    <x-stat icon="bi-list" title="BOOKED ROOMS" :value="$bookedRooms"/>
    <x-stat icon="bi-check-circle" title="AVAILABLE ROOMS" :value="$availableRooms"/>
    <x-stat icon="bi-box-arrow-in-right" title="CHECKED IN" :value="$checkedIn"/>
    <x-stat icon="bi-hourglass-split" title="PENDING PAYMENTS" :value="$pendingPayments"/>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card card-stat">
            <i class="bi bi-cash-stack text-danger"></i>
            <h5>Rs. {{ number_format($totalEarning) }}</h5>
            <small>TOTAL EARNINGS</small>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-stat">
            <i class="bi bi-credit-card text-primary"></i>
            <h5>Rs. {{ number_format($pendingAmount) }}</h5>
            <small>PENDING PAYMENT</small>
        </div>
    </div>
</div>

@endsection
