<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Hotel Management System') }}</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #eef2ff, #ffffff, #fdf2f8);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 1100px;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .content {
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .content h1 {
            font-size: 40px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 16px;
        }

        .content p {
            font-size: 16px;
            color: #6b7280;
            margin-bottom: 32px;
            line-height: 1.6;
        }

        .buttons {
            display: flex;
            gap: 16px;
        }

        .btn {
            padding: 14px 32px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            transition: 0.3s ease;
            text-align: center;
        }

        .btn-primary {
            background: #4f46e5;
            color: white;
        }

        .btn-primary:hover {
            background: #4338ca;
        }

        .btn-outline {
            border: 2px solid #4f46e5;
            color: #4f46e5;
        }

        .btn-outline:hover {
            background: #eef2ff;
        }

        .image-box {
            background: linear-gradient(135deg, #4f46e5, #9333ea);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .image-box img {
            width: 75%;
        }

        .image-box {
            position: relative;
            overflow: hidden;
        }

        .image-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* 👈 makes image FULL */
        }

        /* Responsive */
        @media (max-width: 900px) {
            .container {
                grid-template-columns: 1fr;
            }

            .image-box {
                display: none;
            }

            .content {
                padding: 40px;
            }

            .content h1 {
                font-size: 32px;
            }
        }
    </style>
</head>

<body>

    @auth
        <script>
            window.location.href = "{{ route('dashboard.index') }}";
        </script>
    @endauth

    <div class="container">

        <!-- LEFT CONTENT -->
        <div class="content">
            <h1>Welcome To Our System</h1>

            <p>
                A modern hotel management platform to manage rooms, bookings,
                customers, and staff with ease and efficiency.
            </p>

            <div class="buttons">
                <a href="{{ route('login') }}" class="btn btn-primary">Login</a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-outline">Register</a>
                @endif
            </div>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="image-box">
            <img src="https://static.vecteezy.com/system/resources/previews/015/694/767/non_2x/skyscraper-hotel-building-flat-cartoon-hand-drawn-illustration-template-with-view-on-city-space-of-street-panorama-design-vector.jpg"
                alt="Hotel Illustration">
        </div>

    </div>

</body>

</html>
