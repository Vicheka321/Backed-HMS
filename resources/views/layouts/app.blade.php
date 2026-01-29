<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hotel Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f7ff;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            position: fixed;
            background: #ffffff;
            border-right: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
 
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            font-size: 18px;
            font-weight: 600;
            color: #2563eb;
            border-bottom: 1px solid #e5e7eb;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 24px;
            color: #374151;
            text-decoration: none;
            transition: 0.25s;
        }

        .sidebar a i {
            font-size: 18px;
            color: #2563eb;
        }

        .sidebar a:hover {
            background: #eff6ff;
            color: #2563eb;
        }

        .sidebar a.active {
            background: #2563eb;
            color: #ffffff;
            border-radius: 10px;
            margin: 6px 12px;
        }

        .sidebar a.active i {
            color: #ffffff;
        }

        /* LOGOUT */
        .sidebar-logout {
            margin-top: auto;
            padding: 16px 24px;
            border-top: 1px solid #e5e7eb;
            background: transparent;
            color: #ef4444;
            font-weight: 500;
            cursor: pointer;
        }

        .sidebar-logout i {
            color: #ef4444;
        }

        .sidebar-logout:hover {
            background: #fee2e2;
        }

        /* ===== CONTENT ===== */
        .content {
            margin-left: 250px;
            padding: 25px;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            background: #ffffff;
            border-radius: 14px;
            padding: 15px 25px;
            margin-bottom: 25px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h5 {
            margin: 0;
            font-weight: 600;
            color: #111827;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #374151;
            font-weight: 500;
        }

        .user-box i {
            font-size: 22px;
            color: #2563eb;
        }

        /* ===== CARDS ===== */
        .card-stat {
            background: #ffffff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: 0.3s;
            text-align: center;
        }

        .card-stat:hover {
            transform: translateY(-5px);
        }

        .card-stat i {
            font-size: 32px;
            color: #2563eb;
            margin-bottom: 10px;
        }

        .card-stat h3 {
            font-weight: 600;
            margin: 0;
        }

        .card-stat small {
            color: #6b7280;
            letter-spacing: 1px;
        }
    </style>
</head>

<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <div class="sidebar-header">
        🏨 HOTEL SYSTEM
    </div>

    <a href="{{ route('dashboard.index') }}"
       class="{{ request()->routeIs('dashboard*') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="{{ route('bookings.index') }}"
       class="{{ request()->routeIs('bookings*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i> Bookings
    </a>

    <a href="{{ route('rooms.index') }}"
       class="{{ request()->routeIs('rooms*') ? 'active' : '' }}">
        <i class="bi bi-house-door"></i> Manage Rooms
    </a>



    <!-- LOGOUT -->
    <div style="margin-top:auto;">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-logout w-100 border-0 text-start">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</div>

<!-- ===== CONTENT ===== -->
<div class="content">

    <!-- TOPBAR -->
    <div class="topbar">
        <h5>@yield('title','Dashboard')</h5>
        <div class="user-box">
            <i class="bi bi-person-circle"></i>
            {{ auth()->user()->name ?? 'Admin' }}
        </div>
    </div>

    @yield('content')

</div>

</body>
</html>
