<!DOCTYPE html>
<html>
<head>
<title>Live Score</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#0f172a;color:white;font-family:'Segoe UI';}

.score-box{
    text-align:center;
    padding:20px;
    background:linear-gradient(135deg,#1e293b,#020617);
    border-radius:15px;
    margin-bottom:15px;
}

.ball-btn button{
    margin:5px;width:65px;height:65px;
    border-radius:50%;
}

.ball{
    display:inline-block;margin:5px;
    padding:8px 12px;border-radius:50%;
    background:#e2e8f0;color:black;font-weight:bold;
}

.toss-card{
    background:#fff;color:#000;
    border-radius:12px;padding:15px;margin-bottom:15px;
}
</style>
</head>

<body>

<div class="container py-3">

<!-- ================= TOSS ================= -->
@if(!$match->toss_winner_id)

<div class="toss-card">
<h5 class="text-center">🎯 Toss</h5>

<form method="POST" action="{{ route('match.control.update',$match->id) }}">
@csrf

<select name="toss_winner_id" class="form-select mb-2" required>
<option value="">Select Team</option>
<option value="{{ $match->team1->id }}">{{ $match->team1->name }}</option>
<option value="{{ $match->team2->id }}">{{ $match->team2->name }}</option>
</select>

<select name="toss_decision" class="form-select mb-2" required>
<option value="">Decision</option>
<option value="bat">Bat</option>
<option value="bowl">Bowl</option>
</select>
<!-- Total Overs -->
        <label class="mb-1">Total Overs</label>
        <input 
            type="number"
            name="total_overs"
            class="form-control mb-3"
            value="20"
            min="1"
            max="50"
            required
        >

        <input type="hidden" name="status" value="live">

<button class="btn btn-success w-100">Start Match</button>

</form>
</div>

@endif

<!-- ================= PLAYER SELECT ================= -->

@if($match->toss_winner_id && !$state)

<div class="toss-card">
<h5 class="text-center">🏏 Select Players</h5>

<form method="POST" action="/start-match/{{ $match->id }}">
@csrf

<label>Batting Mode</label>
<select name="batting_mode" class="form-select mb-2">
<option value="2">2 Batsmen</option>
<option value="1">Single Batsman</option>
</select>

<label>Striker</label>
<select name="striker_id" class="form-select mb-2">
@foreach($battingPlayers as $p)
<option value="{{ $p->id }}">{{ $p->name }}</option>
@endforeach
</select>

<label>Non-Striker</label>
<select name="non_striker_id" class="form-select mb-2">
@foreach($battingPlayers as $p)
<option value="{{ $p->id }}">{{ $p->name }}</option>
@endforeach
</select>

<label>Bowler</label>
<select name="bowler_id" class="form-select mb-2">
@foreach($bowlingPlayers as $p)
<option value="{{ $p->id }}">{{ $p->name }}</option>
@endforeach
</select>

<button class="btn btn-primary w-100">Start Scoring</button>

</form>
</div>

@endif

<!-- ================= SCORE ================= -->

<div class="score-box">

<h4>
{{ $match->battingTeam->name ?? $match->team1->name }}
vs
{{ $match->bowlingTeam->name ?? $match->team2->name }}
</h4>

@if($match->toss_winner_id)
<small>
Toss: {{ $match->tossWinner->name }} chose {{ $match->toss_decision }}
</small>
@endif

<h1 id="score">
@if($score->innings == 1)
{{ $score->team1_runs }}/{{ $score->team1_wickets }} ({{ $score->team1_overs }})
@else
{{ $score->team2_runs }}/{{ $score->team2_wickets }} ({{ $score->team2_overs }})
@endif
</h1>

@if($score->innings == 2)
<h5>🎯 Target: {{ $score->target }}</h5>
@endif

@if($score->winner_team_id)
<div class="alert alert-success">
🏆 Match Finished
</div>
@endif

</div>

<!-- ================= BUTTONS ================= -->

<div class="text-center ball-btn">

@if($state && $match->status == 'live')

<button onclick="sendRun(0)" class="btn btn-secondary">0</button>
<button onclick="sendRun(1)" class="btn btn-primary">1</button>
<button onclick="sendRun(2)" class="btn btn-info">2</button>
<button onclick="sendRun(3)" class="btn btn-warning">3</button>
<button onclick="sendRun(4)" class="btn btn-success">4</button>
<button onclick="sendRun(6)" class="btn btn-danger">6</button>
<button onclick="sendWicket()" class="btn btn-dark">W</button>

@elseif(!$match->toss_winner_id)
<p>⚠️ Complete Toss</p>

@elseif(!$state)
<p>⚠️ Select Players First</p>

@else
<p>🏁 Match Finished</p>
@endif

</div>

<!-- ================= BALLS ================= -->

<div id="balls" class="text-center mt-3"></div>

<div class="mt-3">
<h5>🎙 Commentary</h5>
<div id="commentary"></div>
</div>

</div>

<script>
function sendRun(r){
fetch(`/ball/{{ $match->id }}`,{
method:'POST',
headers:{
'Content-Type':'application/json',
'X-CSRF-TOKEN':'{{ csrf_token() }}'
},
body:JSON.stringify({runs:r})
});
}

function sendWicket(){
fetch(`/ball/{{ $match->id }}`,{
method:'POST',
headers:{
'Content-Type':'application/json',
'X-CSRF-TOKEN':'{{ csrf_token() }}'
},
body:JSON.stringify({runs:0,is_wicket:1})
});
}

// LIVE REFRESH
setInterval(()=>{
fetch(`/live-data/{{ $match->id }}`)
.then(res=>res.json())
.then(data=>{

let balls="",comm="";

data.balls.forEach(b=>{
balls+=`<span class="ball">${b.runs} ${b.is_wicket?'W':''}</span>`;
});

data.balls.slice().reverse().forEach(b=>{
comm+=`<p>${b.commentary ?? ''}</p>`;
});

document.getElementById('balls').innerHTML=balls;
document.getElementById('commentary').innerHTML=comm;

});
},2000);
</script>

</body>
</html>