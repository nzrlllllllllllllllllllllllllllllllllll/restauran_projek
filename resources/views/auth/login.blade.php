<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - wardangss</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #4a0e16; /* deep wine */
            background-image:
                linear-gradient(135deg, rgba(74, 14, 22, 0.95) 0%, rgba(41, 8, 12, 0.95) 100%),
                url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="20" height="20" patternUnits="userSpaceOnUse"><path d="M 20 0 L 0 0 0 20" fill="none" stroke="rgba(255,255,255,0.04)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: white;
            padding: 45px 40px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 420px;
            animation: fadeInUp 0.5s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo h1 {
            color: #c7a86d; /* champagne */
            font-size: 32px;
            margin: 0;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .logo p {
            color: #64748b;
            font-size: 14px;
            margin-top: 5px;
            font-weight: 500;
        }

        .form-label {
            color: #1e293b;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .form-control {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 15px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #c7a86d;
            box-shadow: 0 0 0 0.2rem rgba(199, 168, 109, 0.2);
            outline: none;
        }

        .btn-login {
            background-color: #c7a86d;
            border: none;
            color: #4a0e16;
            padding: 13px;
            width: 100%;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            transition: all 0.3s ease;
            margin-top: 10px;
            letter-spacing: 0.3px;
        }

        .btn-login:hover {
            background-color: #a98e57;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(199, 168, 109, 0.35);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alert {
            border-radius: 10px;
            margin-bottom: 20px;
            border: none;
            padding: 12px 16px;
            font-size: 14px;
        }

        .alert-danger {
            background-color: #3a0f15;
            color: #ffc9c9;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="logo">
            <h1>wardangss</h1>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="namauser" class="form-label">Username</label>
                <input id="namauser" type="text" class="form-control" name="namauser" value="{{ old('namauser') }}"
                    required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" class="form-control" name="password" required>
            </div>

            <button type="submit" class="btn btn-login">Masuk</button>
        </form>
    </div>
</body>

</html>
