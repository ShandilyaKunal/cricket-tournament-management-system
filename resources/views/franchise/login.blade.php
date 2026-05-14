<!DOCTYPE html>
<html>
<head>
    <title>Franchise Login</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: linear-gradient(135deg, #198754, #14532d);
            min-height: 100vh;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 16px;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
        }

        .btn-login {
            padding: 12px;
            font-size: 16px;
            border-radius: 10px;
        }

        /* 📱 Mobile */
        @media(max-width:576px){
            .login-card {
                padding: 20px;
            }

            h3 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh; padding:15px;">

    <div class="card login-card shadow p-4 text-center">

        <!-- Title -->
        <h3 class="mb-3 fw-bold text-dark">🏏 Franchise Login</h3>

        <!-- Session Messages -->
        <!-- ERROR -->
    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Login Failed',
            text: "{{ session('error') }}"
        });
    </script>
    @endif

        @if(session('success'))
            <div class="alert alert-success py-2">{{ session('success') }}</div>
        @endif

        <!-- Form -->
        <form method="POST" action="/franchise/login">
            @csrf

            <!-- Email -->
            <div class="mb-3 text-start">
                <label class="form-label">Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       required>

                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3 text-start">
                <label class="form-label">Password</label>
                <input type="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required>

                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember -->
            <div class="form-check mb-3 text-start">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small" for="remember">
                    Remember me
                </label>
            </div>

            <!-- Links -->
            <div class="d-flex justify-content-between mb-3 small">
                <a href="{{ route('franchise.register') }}" class="text-decoration-none">
                    Register
                </a>

                <a href="{{ route('password.request') }}" class="text-decoration-none">
                    Forgot?
                </a>
            </div>

            <!-- Button -->
            <button type="submit" class="btn btn-primary w-100 btn-login">
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>