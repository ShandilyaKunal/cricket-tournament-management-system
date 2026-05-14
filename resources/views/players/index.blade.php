<!DOCTYPE html>
<html>
<head>
    <title>Team Players</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        /* FILTER BUTTONS */
        .filter-btn {
            margin-right: 8px;
            border-radius: 20px;
        }

        /* PLAYER CARD */
        .player-card {
            background: #fff;
            border-radius: 14px;
            padding: 15px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
            text-align: center;
            transition: 0.3s;
        }

        .player-card:hover {
            transform: translateY(-5px);
        }

        .player-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #0d6efd;
        }

        .player-name {
            font-weight: 700;
            margin-top: 10px;
        }

        .player-info {
            font-size: 14px;
            color: #555;
            margin: 3px 0;
        }

        /* ROLE BADGES */
        .badge-role {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            margin-top: 5px;
        }

        .batsman { background: #d1e7dd; color: #0f5132; }
        .bowler { background: #f8d7da; color: #842029; }
        .allrounder { background: #fff3cd; color: #664d03; }

        @media (max-width: 576px) {
            .page-header {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

            .page-header a {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container py-4">

    <!-- HEADER -->
    <div class="page-header">
        <h3 class="fw-bold">🏏 Team: {{ $team->name }} Players</h3>

        <a href="{{ route('players.create', $team->id) }}" class="btn btn-primary">
            + Add Player
        </a>
    </div>

    <!-- FILTER BUTTONS -->
    <div class="mb-3 text-center">
        <button class="btn btn-outline-dark filter-btn" onclick="filterPlayers('all')">All</button>
        <button class="btn btn-outline-success filter-btn" onclick="filterPlayers('Batsman')">Batsman</button>
        <button class="btn btn-outline-danger filter-btn" onclick="filterPlayers('Bowler')">Bowler</button>
        <button class="btn btn-outline-warning filter-btn" onclick="filterPlayers('All Rounder')">All Rounder</button>
    </div>

    <!-- PLAYER CARDS -->
    <div class="row g-3">

        @foreach($players as $player)

        <div class="col-12 col-sm-6 col-md-4 col-lg-3 player-item"
             data-role="{{ $player->role }}">

            <div class="player-card">

                @if($player->image)
                    <img src="{{ asset('uploads/players/'.$player->image) }}" class="player-img">
                @else
                    <img src="https://via.placeholder.com/80" class="player-img">
                @endif

                <div class="player-name">{{ $player->name }}</div>

                <div class="player-info">🎂 Age: {{ $player->age }}</div>

                <!-- ROLE BADGE -->
                <div class="badge-role 
                    @if($player->role=='Batsman') batsman
                    @elseif($player->role=='Bowler') bowler
                    @else allrounder @endif">
                    {{ $player->role }}
                </div>

                <div class="player-info mt-2">
                    📝 {{ $player->description }}
                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

<!-- FILTER SCRIPT -->
<script>
function filterPlayers(role) {
    let players = document.querySelectorAll('.player-item');

    players.forEach(player => {
        if (role === 'all') {
            player.style.display = 'block';
        } else {
            if (player.getAttribute('data-role') === role) {
                player.style.display = 'block';
            } else {
                player.style.display = 'none';
            }
        }
    });
}
</script>

</body>
</html>