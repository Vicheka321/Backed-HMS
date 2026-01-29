<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Email Verification | Hotel Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f3f6ff, #fdfbff);
        }

        .auth-card {
            width: 100%;
            max-width: 460px;
            background: #ffffff;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.25);
            text-align: center;
        }

        .logo {
            font-size: 34px;
            margin-bottom: 10px;
        }

        h2 {
            color: #2563eb;
            margin-bottom: 10px;
            font-weight: 600;
        }

        p {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .success {
            background: #ecfdf5;
            color: #047857;
            padding: 12px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            flex: 1;
            padding: 12px;
            border-radius: 12px;
            border: none;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-primary {
            background: #2563eb;
            color: #ffffff;
        }

        .btn-primary:hover {
            background: #1e40af;
            box-shadow: 0 10px 25px rgba(37,99,235,0.4);
        }

        .btn-outline {
            background: transparent;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .btn-outline:hover {
            background: #fee2e2;
        }

        .footer {
            margin-top: 25px;
            font-size: 12px;
            color: #9ca3af;
        }
    </style>
</head>
<body>

<div class="auth-card">
    <div class="logo">🏨</div>

    <h2>Verify Your Email</h2>

    <p>
        Thanks for signing up! Before getting started, please verify your email address
        by clicking on the link we sent to your email.
    </p>

    @if (session('status') === 'verification-link-sent')
        <div class="success">
            A new verification link has been sent to your email address.
        </div>
    @endif

    <div class="actions">
        <!-- Resend Verification -->
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary">
                Resend Email
            </button>
        </form>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline">
                Logout
            </button>
        </form>
    </div>

    <div class="footer">
        © {{ date('Y') }} Hotel Management System
    </div>
</div>

</body>
</html>
