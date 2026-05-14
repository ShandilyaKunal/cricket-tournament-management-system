<!DOCTYPE html>
<html>
<head>
    <title>Franchise Registration</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #198754, #14532d);
            min-height: 100vh;
        }

        .register-card {
            width: 100%;
            max-width: 450px;
            border-radius: 16px;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
        }

        .btn-register {
            padding: 12px;
            font-size: 16px;
            border-radius: 10px;
        }

        /* 📱 Mobile */
        @media(max-width:576px){
            .register-card {
                padding: 20px;
            }

            h3 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center"
     style="min-height:100vh; padding:15px;">

    <div class="card register-card shadow p-4">

        <!-- Title -->
        <h3 class="mb-3 text-center fw-bold">🏏 Franchise Registration</h3>

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success py-2">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="/franchise/register" enctype="multipart/form-data">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label class="form-label">Franchise Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <!-- Logo -->
            <div class="mb-3">
                <label class="form-label">Logo</label>
                <input type="file" name="logo" class="form-control">
            </div>

            <!-- Button -->
            <button class="btn btn-primary w-100 btn-register">
                Register Franchise
            </button>

        </form>

    </div>

</div>

</body>
</html>