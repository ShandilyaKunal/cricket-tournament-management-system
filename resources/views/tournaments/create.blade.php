<!DOCTYPE html>
<html>
<head>
    <title>Create Tournament</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #198754, #14532d);
            min-height: 100vh;
        }

        .form-card {
            width: 100%;
            max-width: 600px;
            border-radius: 16px;
        }

        .form-control, .form-select {
            padding: 12px;
            border-radius: 10px;
        }

        .btn {
            border-radius: 10px;
        }

        /* 📱 Mobile */
        @media(max-width:576px){
            h4 {
                font-size: 18px;
            }

            .form-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center"
     style="min-height:100vh; padding:15px;">

    <div class="card form-card shadow-lg border-0">

        <!-- Header -->
        <div class="card-header bg-success text-white text-center rounded-top">
            <h4 class="mb-0">🏏 Create Tournament</h4>
        </div>

        <div class="card-body">

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="tournamentForm" method="POST" action="{{ route('tournaments.store') }}">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label">Tournament Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter tournament name" required>
                </div>

                <!-- Location -->
                <div class="mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" placeholder="Enter location" required>
                </div>

                <!-- Teams -->
                <div class="mb-3">
                    <label class="form-label">Number of Teams</label>
                    <select name="max_teams" class="form-select">
                        <option value="8">8 Teams</option>
                        <option value="16">16 Teams</option>
                    </select>
                </div>

                <!-- Dates -->
                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                </div>

                <!-- Format -->
                <div class="mb-3">
                    <label class="form-label">Format</label>
                    <select name="format" class="form-select" required>
                        <option value="">Select Format</option>
                        <option value="league">League</option>
                        <option value="knockout">Knockout</option>
                        <option value="hybrid">Hybrid</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="d-flex flex-column flex-md-row justify-content-between gap-2">

                    <a href="{{ route('tournaments.index') }}" class="btn btn-secondary w-100">
                        ← Back
                    </a>

                    <button type="submit" id="submitBtn" class="btn btn-success w-100">
                        <span id="btnText">Create Tournament</span>
                        <span id="spinner" class="spinner-border spinner-border-sm d-none"></span>
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
/* Loading Spinner */
document.getElementById('tournamentForm').addEventListener('submit', function() {
    document.getElementById('btnText').classList.add('d-none');
    document.getElementById('spinner').classList.remove('d-none');
});

/* Success Alert */
if(session('success'))
Swal.fire({
    icon: 'success',
    title: 'Tournament Created!',
    text: "{{ session('success') }}",
    timer: 2000,
    showConfirmButton: false
});
</script>

</body>
</html>