<!DOCTYPE html>
<html>
<head>
    <title>Franchise Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <!-- 👤 TEAM PROFILE -->
        <div class="d-flex align-items-center mb-4">

            @if($franchise->logo)
                <img src="/uploads/franchises/{{ $franchise->logo }}" 
                     width="80" class="me-3 rounded">
            @endif

            <div>
                <h3>{{ $franchise->name }} 🏏</h3>
                <p class="text-muted mb-0">{{ $franchise->email }}</p>
            </div>

        </div>

        <!-- 🔘 ACTION BUTTONS -->
        <div class="row text-center">

            <!-- Players -->
            <div class="col-md-3">
                <a href="{{ route('players.index', $franchise->id) }}" 
                   class="btn btn-primary w-100 mb-2">
                   👥 View Players
                </a>
            </div>

            <!-- Add Player -->
            <div class="col-md-3">
                <a href="{{ route('players.create', $franchise->id) }}" 
                   class="btn btn-success w-100 mb-2">
                   ➕ Add Player
                </a>
            </div>

            <!-- Join Tournament -->
            <div class="col-md-3">
                <a href="/tournaments" 
                   class="btn btn-warning w-100 mb-2">
                   🏆 Join Tournament
                </a>
            </div>

            <!-- Squad -->
            <div class="col-md-3">
                <a href="/squad/{{ $franchise->id }}" 
                   class="btn btn-info w-100 mb-2">
                   🎯 Select Squad
                </a>
            </div>

        </div>

        <!-- 🔻 LOGOUT -->
        <div class="mt-4 text-center">
            <a href="/franchise/logout" class="btn btn-danger">
                Logout
            </a>
        </div>

    </div>

</div>

</body>
</html>