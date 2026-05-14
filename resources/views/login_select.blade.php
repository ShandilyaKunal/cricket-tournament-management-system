<!DOCTYPE html>
<html>
<head>
    <title>Login Selection</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #198754, #14532d);
            min-height: 100vh;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            border-radius: 16px;
        }

        .login-btn {
            padding: 14px;
            font-size: 16px;
            border-radius: 10px;
        }

        /* 📱 Mobile spacing */
        @media(max-width:576px){
            .login-card {
                padding: 25px;
            }

            h3 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh; padding:15px;">

    <div class="card login-card p-4 text-center shadow">

        <h3 class="mb-4 fw-bold">Choose Login Type</h3>

        <!-- User Login -->
        <a href="{{ route('user.login') }}" class="btn btn-primary login-btn mb-3 w-100">
            👤 User Login
        </a>

        <!-- Team Login -->
        <a href="{{ route('team.login') }}" class="btn btn-success login-btn w-100">
            🏏 Team Login
        </a>

    </div>

</div>

</body>
</html>