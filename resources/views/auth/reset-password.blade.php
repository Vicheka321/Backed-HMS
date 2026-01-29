<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password | Hotel Management System</title>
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
            max-width: 450px;
            background: #ffffff;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.25);
        }

        .logo {
            text-align: center;
            font-size: 34px;
            margin-bottom: 10px;
        }

        .auth-card h2 {
            text-align: center;
            color: #2563eb;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .auth-card p {
            text-align: center;
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            color: #374151;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37,99,235,0.15);
        }

        .btn {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: none;
            background: #2563eb;
            color: #ffffff;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn:hover {
            background: #1e40af;
            box-shadow: 0 10px 25px rgba(37,99,235,0.4);
        }

        .error {
            font-size: 12px;
            color: #dc2626;
            margin-top: 6px;
        }

        .footer-text {
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
            margin-top: 22px;
        }
    </style>
</head>
<body>

<div class="auth-card">
    <div class="logo">🏨</div>

    <h2>Reset Password</h2>
    <p>Create a new password for your account</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email -->
        <div class="form-group">
            <label>Email</label>
            <input type="email"
                   name="email"
                   value="{{ old('email', $request->email) }}"
                   required
                   autofocus>

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- New Password -->
        <div class="form-group">
            <label>New Password</label>
            <input type="password"
                   name="password"
                   required>

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password"
                   name="password_confirmation"
                   required>

            @error('password_confirmation')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">
            Reset Password
        </button>
    </form>

    <div class="footer-text">
        © {{ date('Y') }} Hotel Management System
    </div>
</div>

</body>
</html>
