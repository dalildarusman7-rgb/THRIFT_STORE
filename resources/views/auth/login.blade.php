
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - THRIFT STORE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #172554, #334155);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.2);
        }

        .brand {
            color: #172554;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .btn-login {
            background: #172554;
            color: white;
            padding: 12px;
            border-radius: 8px;
        }

        .btn-login:hover {
            background: #1e40af;
            color: white;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <h2 class="brand">THRIFT STORE</h2>
        <p class="text-muted">Sistem Informasi Penjualan Pakaian Bekas</p>
        <hr>
        <h5>LOGIN ADMIN</h5>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email Admin</label>
            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Masukkan email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button type="submit" class="btn btn-login w-100">
            Login
        </button>
    </form>

    <p class="text-center text-muted mt-4 mb-0">
        &copy; 2026 THRIFT STORE
    </p>

</div>

</body>
</html>
