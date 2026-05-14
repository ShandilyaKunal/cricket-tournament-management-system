<!DOCTYPE html>
<html>
<head>
<title>Match Control</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f4f6f9;}

.card{
    border:none;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
}

.header{
    background:linear-gradient(135deg,#1e293b,#0f172a);
    color:white;
    padding:15px;
    border-radius:12px;
    text-align:center;
    margin-bottom:20px;
}
</style>
</head>

<body>

<div class="container py-4">

<!-- HEADER -->
<div class="header">
    <h4>{{ $match->team1->name }} vs {{ $match->team2->name }}</h4>
    <small>Match Control Panel</small>
</div>

<!-- SUCCESS -->
@if(session('success'))
<script>
Swal.fire({
    toast:true,
    position:'top-end',
    icon:'success',
    title:"{{ session('success') }}",
    showConfirmButton:false,
    timer:2000
});
</script>
@endif

<!-- FORM -->
<div class="card">
<div class="card-body">

<form method="POST" action="{{ route('match.control.update', $match->id) }}">
@csrf

<!-- TOSS -->
<h5 class="mb-3">🎯 Toss Settings</h5>

<label class="fw-bold">Toss Winner</label>
<select name="toss_winner_id" class="form-select mb-3">
    <option value="{{ $match->team1->id }}">
        {{ $match->team1->name }}
    </option>
    <option value="{{ $match->team2->id }}">
        {{ $match->team2->name }}
    </option>
</select>

<label class="fw-bold">Decision</label>
<select name="toss_decision" class="form-select mb-3">
    <option value="bat">Bat First</option>
    <option value="bowl">Bowl First</option>
</select>

<hr>

<!-- STATUS -->
<h5 class="mb-3">📊 Match Status</h5>

<select name="status" class="form-select mb-3">
    <option value="upcoming">Upcoming</option>
    <option value="live">Live</option>
    <option value="completed">Completed</option>
</select>

<!-- SUBMIT -->
<button class="btn btn-success w-100">
    ✅ Save Match Settings
</button>

</form>

</div>
</div>

<!-- CURRENT INFO -->
<div class="card mt-3">
<div class="card-body">

<h6 class="fw-bold">📌 Current Match Info</h6>

<p>
<b>Toss:</b>
{{ $match->tossWinner->name ?? 'Not Done' }}
({{ $match->toss_decision ?? '-' }})
</p>

<p>
<b>Batting:</b>
{{ $match->battingTeam->name ?? '-' }}
</p>

<p>
<b>Bowling:</b>
{{ $match->bowlingTeam->name ?? '-' }}
</p>

<p>
<b>Status:</b>
{{ strtoupper($match->status) }}
</p>

</div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>