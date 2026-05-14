<!DOCTYPE html>
<html>
<head>
    <title>Create Match</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            min-height: 100vh;
        }

        .match-card {
            width: 100%;
            max-width: 700px;
            border-radius: 16px;
            border: none;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.25);
        }

        .card-header {
            background: linear-gradient(135deg, #16a34a, #15803d);
            color: white;
            text-align: center;
            padding: 18px;
            font-weight: 600;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #1f2937;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 11px;
        }

        .btn {
            border-radius: 10px;
            padding: 10px 16px;
        }

        .btn-success {
            background: #16a34a;
            border: none;
        }

        .btn-success:hover {
            background: #15803d;
        }

        /* 📱 Mobile */
        @media(max-width:768px){
            .card-header {
                font-size: 16px;
            }

            .match-card {
                margin: 10px;
            }

            .d-flex {
                flex-direction: column;
                gap: 10px;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center"
     style="min-height:100vh; padding:15px;">

    <div class="card match-card shadow-lg">

        <!-- HEADER -->
        <div class="card-header">
            🏏 Create New Match
        </div>

        <div class="card-body p-4">

            {{-- Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="matchForm" method="POST" action="{{ route('matches.store') }}">
                @csrf

                <!-- Tournament -->
                <div class="mb-3">
                    <label class="form-label">Tournament</label>
                    <select name="tournament_id" class="form-select" required>
                        <option value="">Select Tournament</option>
                        @foreach($tournaments as $t)
                            <option value="{{ $t->id }}">{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Teams -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Team 1</label>
                        <select name="team1_id" id="team1" class="form-select" required>
                            <option value="">Select Team 1</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}">{{ $team->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Team 2</label>
                        <select name="team2_id" id="team2" class="form-select" required>
                            <option value="">Select Team 2</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}">{{ $team->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Date -->
                <div class="mb-3">
                    <label class="form-label">Match Date & Time</label>
                    <input type="datetime-local" name="match_date" class="form-control" required>
                </div>

                <!-- Venue -->
                <div class="mb-3">
                    <label class="form-label">Venue</label>
                    <input type="text" name="venue" class="form-control" placeholder="Enter stadium / ground" required>
                </div>

                <!-- Round + Status -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Round</label>
                        <select name="round" class="form-select">
                            <option value="league">League</option>
                            <option value="quarterfinal">Quarterfinal</option>
                            <option value="semifinal">Semifinal</option>
                            <option value="final">Final</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="upcoming">Upcoming</option>
                            <option value="live">Live</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-between mt-3">

                    <a href="{{ route('matches.index') }}" class="btn btn-secondary">
                        ← Back
                    </a>

                    <button type="submit" id="submitBtn" class="btn btn-success">
                        <span id="btnText">Create Match</span>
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
/* Prevent same team */
document.getElementById('matchForm').addEventListener('submit', function(e) {

    let t1 = document.getElementById('team1').value;
    let t2 = document.getElementById('team2').value;

    if (t1 === t2) {
        e.preventDefault();

        Swal.fire({
            icon: 'error',
            title: 'Invalid Match',
            text: 'Both teams cannot be same!'
        });

        return;
    }

    // loading
    document.getElementById('btnText').classList.add('d-none');
    document.getElementById('spinner').classList.remove('d-none');
});

/* Success Alert */
if(session('success'))
Swal.fire({
    icon: 'success',
    title: 'Match Created!',
    text: "{{ session('success') }}",
    timer: 2000,
    showConfirmButton: false
});
</script>

</body>
</html>