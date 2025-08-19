<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Laundry Express</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #00bfa6, #e0f7fa);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 380px;
        }

        .login-card .card-header {
            background: transparent;
            border-bottom: none;
        }

        .login-card h4 {
            font-weight: bold;
            color: #00897b;
        }

        .btn-primary {
            background-color: #00bfa6;
            border: none;
        }

        .btn-primary:hover {
            background-color: #00997a;
        }

        label {
            font-weight: 500;
            color: #444;
        }

        .form-control:focus {
            border-color: #00bfa6;
            box-shadow: 0 0 5px rgba(0, 191, 166, 0.5);
        }
    </style>
</head>
<body>
    <div class="card login-card shadow">
        <div class="card-header text-center">
            <h4>Login</h4>
            <p class="text-muted small">Masuk sebagai Admin / Karyawan</p>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <form action="{{ route('login.process') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required placeholder="Masukkan email">
                </div>
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
