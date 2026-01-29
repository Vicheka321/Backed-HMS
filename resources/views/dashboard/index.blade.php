@extends('layouts.app')

@section('content')

{{-- ===== STYLES ===== --}}
<style>
    body { background:#f3f4f6; }

    .bi-header{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:20px;
    }

    .bi-title{
        font-size:20px;
        font-weight:700;
        color:#1f2937;
    }

    .bi-filter{
        background:#fff;
        padding:8px 12px;
        border-radius:8px;
        box-shadow:0 2px 8px rgba(0,0,0,.08);
        display:flex;
        align-items:center;
        gap:8px;
    }

    .kpi-card{
        background:#fff;
        border-radius:10px;
        padding:18px;
        box-shadow:0 4px 16px rgba(0,0,0,.08);
    }

    .kpi-label{
        font-size:12px;
        color:#6b7280;
        font-weight:600;
        text-transform:uppercase;
    }

    .kpi-value{
        font-size:30px;
        font-weight:800;
        color:#111827;
        margin-top:6px;
    }

    .kpi-sub{
        font-size:12px;
        color:#9ca3af;
    }

    .bi-card{
        background:#fff;
        border-radius:10px;
        padding:22px;
        box-shadow:0 4px 16px rgba(0,0,0,.08);
    }

    .bi-card-title{
        font-size:14px;
        font-weight:700;
        color:#1f2937;
        margin-bottom:12px;
    }

    .primary{ color:#2563eb }
    .success{ color:#16a34a }
    .danger{ color:#dc2626 }
</style>

{{-- ===== HEADER ===== --}}
<div class="bi-header">
    <div class="bi-title">Hotel Dashboard</div>

    {{-- DATE FILTER (AUTO SUBMIT) --}}
    <form method="GET" id="dateFilterForm" class="bi-filter">
        <input type="hidden" name="from" id="fromDate">
        <input type="hidden" name="to" id="toDate">

        <input type="text"
               id="dateRange"
               class="form-control form-control-sm"
               readonly
               style="min-width:200px"
               value="{{ request('from', now()->toDateString()) }} to {{ request('to', now()->toDateString()) }}">
    </form>
</div>

{{-- ===== KPI ROW ===== --}}
<div class="row g-3">
    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-label">Total Rooms</div>
            <div class="kpi-value">{{ $totalRooms }}</div>
            <div class="kpi-sub">All rooms</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-label">Bookings</div>
            <div class="kpi-value primary">{{ $reservations }}</div>
            <div class="kpi-sub">Selected period</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-label">Checked In</div>
            <div class="kpi-value success">{{ $checkedIn }}</div>
            <div class="kpi-sub">Active stays</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="kpi-card">
            <div class="kpi-label">Available Rooms</div>
            <div class="kpi-value">{{ $availableRooms }}</div>
            <div class="kpi-sub">Ready to book</div>
        </div>
    </div>
</div>

{{-- ===== EARNINGS ===== --}}
<div class="row g-3 mt-3">
    <div class="col-md-4">
        <div class="bi-card">
            <div class="bi-card-title">Total Earnings</div>
            <div class="kpi-value primary">
                ${{ number_format($totalEarning,2) }}
            </div>
            <small class="text-muted">Paid revenue</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="bi-card">
            <div class="bi-card-title">Pending Amount</div>
            <div class="kpi-value danger">
                ${{ number_format($pendingAmount,2) }}
            </div>
            <small class="text-muted">Unpaid balance</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="bi-card">
            <div class="bi-card-title">Pending Payments</div>
            <div class="kpi-value">{{ $pendingPayments }}</div>
            <small class="text-muted">Bookings</small>
        </div>
    </div>
</div>

{{-- ===== EARNINGS BY DAY ===== --}}
{{-- <div class="row mt-4">
    <div class="col-md-12">
        <div class="bi-card">
            <div class="bi-card-title">Earnings by Day</div>
            <canvas id="earningChart" height="90"></canvas>
        </div>
    </div>
</div> --}}

{{-- ===== SCRIPTS ===== --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
/* SAFE LOCAL DATE FORMATTER (NO TIMEZONE BUG) */
function formatDateLocal(date) {
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2, '0');
    const d = String(date.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
}

/* DATE RANGE PICKER */
flatpickr("#dateRange", {
    mode: "range",
    dateFormat: "Y-m-d",

    defaultDate: [
        "{{ request('from', now()->toDateString()) }}",
        "{{ request('to', now()->toDateString()) }}"
    ],

    onClose: function(dates) {

        // SINGLE DAY
        if (dates.length === 1) {
            const day = formatDateLocal(dates[0]);
            fromDate.value = day;
            toDate.value   = day;
            dateFilterForm.submit();
        }

        // RANGE
        if (dates.length === 2) {
            fromDate.value = formatDateLocal(dates[0]);
            toDate.value   = formatDateLocal(dates[1]);
            dateFilterForm.submit();
        }
    }
});

/* CHART */
const labels   = {!! json_encode($chartData->pluck('day')) !!};
const earnings = {!! json_encode($chartData->pluck('earnings')) !!};

new Chart(document.getElementById('earningChart'), {
    type: 'line',
    data: {
        labels,
        datasets: [{
            label: 'Earnings',
            data: earnings,
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37,99,235,.15)',
            tension: 0.4,
            fill: true,
            pointRadius: 4
        }]
    },
    options: {
        responsive:true,
        plugins:{ legend:{ display:false }},
        scales:{ y:{ beginAtZero:true }}
    }
});
</script>

@endsection
