<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    background: #f4f6f9;
}

/* Header */
.score-header {
    background: linear-gradient(135deg, #1e293b, #0f172a);
    color: white;
    padding: 18px;
    border-radius: 12px;
    text-align: center;
    margin-bottom: 20px;
}

/* Card */
.card {
    border: none;
    border-radius: 14px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

/* Team box */
.team-box {
    background: #fff;
    padding: 15px;
    border-radius: 12px;
    border: 1px solid #eee;
    margin-bottom: 15px;
}

/* Inputs */
.form-control, .form-select {
    border-radius: 10px;
    padding: 10px;
}

/* Labels */
label {
    font-weight: 600;
    font-size: 14px;
}

/* Button */
.btn-success {
    border-radius: 10px;
    padding: 10px 18px;
}

/* Mobile fix */
@media (max-width: 576px) {
    .score-header h3 {
        font-size: 18px;
    }

    .score-header h5 {
        font-size: 14px;
    }

    .text-end {
        text-align: center !important;
    }

    .btn-success {
        width: 100%;
    }
}
</style>

<div class="container py-3">

    <!-- HEADER -->
    <div class="score-header">
        <h3 class="mb-1">🏏 Live Score Update</h3>
        <h5 class="mb-0">
            {{ $match->team1->name }}
            <span class="text-warning">VS</span>
            {{ $match->team2->name }}
        </h5>
    </div>

    <!-- SUCCESS ALERT -->
    @if(session('success'))
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
        });
        </script>
    @endif

    <!-- FORM -->
    <div class="card">
        <div class="card-body p-3 p-md-4">

            <form method="POST" action="{{ route('score.update',$match->id) }}">
                @csrf

                <div class="row">

                    <!-- TEAM 1 -->
                    <div class="col-12 col-md-6">
                        <div class="team-box">

                            <h5 class="text-primary fw-bold">
                                {{ $match->team1->name }}
                            </h5>

                            <label>Runs</label>
                            <input type="number" name="team1_runs"
                                   value="{{ $score->team1_runs }}"
                                   class="form-control mb-2">

                            <label>Wickets</label>
                            <input type="number" name="team1_wickets"
                                   value="{{ $score->team1_wickets }}"
                                   class="form-control mb-2">

                            <label>Overs</label>
                            <input type="text" name="team1_overs"
                                   value="{{ $score->team1_overs }}"
                                   class="form-control">

                        </div>
                    </div>

                    <!-- TEAM 2 -->
                    <div class="col-12 col-md-6">
                        <div class="team-box">

                            <h5 class="text-danger fw-bold">
                                {{ $match->team2->name }}
                            </h5>

                            <label>Runs</label>
                            <input type="number" name="team2_runs"
                                   value="{{ $score->team2_runs }}"
                                   class="form-control mb-2">

                            <label>Wickets</label>
                            <input type="number" name="team2_wickets"
                                   value="{{ $score->team2_wickets }}"
                                   class="form-control mb-2">

                            <label>Overs</label>
                            <input type="text" name="team2_overs"
                                   value="{{ $score->team2_overs }}"
                                   class="form-control">

                        </div>
                    </div>

                </div>

                <!-- STATUS -->
                <div class="mt-3">
                    <label class="form-label">Match Status</label>
                    <select name="status" class="form-select">
                        <option value="live">Live</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>

                <!-- BUTTON -->
                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-success">
                        🔄 Update Score
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>