<!DOCTYPE html>
<html>
<head>
    <title>Select Squad</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .player-card {
            background: #fff;
            border-radius: 14px;
            padding: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            cursor: pointer;
            transition: 0.3s;
            border: 2px solid transparent;
            text-align: center;
        }

        .player-card:hover {
            transform: translateY(-3px);
        }

        .player-card.selected {
            border-color: #198754;
            background: #eaffea;
        }

        .player-name {
            font-weight: 600;
        }

        .counter {
            font-weight: bold;
            color: #198754;
        }

        input[type="checkbox"] {
            display: none;
        }

        #playersSection {
            display: none;
        }
    </style>
</head>

<body>

<div class="container py-4">

    <!-- HEADER -->
    <div class="header">
        <h3>🏏 Select Playing XI</h3>
        <p>Step 1: Select Tournament → Step 2: Select Squad</p>

        <div>
            Selected Players: <span class="counter" id="count">0</span> / 11
        </div>
    </div>

    <!-- TOURNAMENT SELECT -->
    <div class="mb-4 text-center">
        <select id="tournamentSelect" class="form-select w-50 mx-auto" onchange="loadPlayers()">
            <option value="">-- Select Tournament --</option>

            @foreach($tournaments as $tournament)
                <option value="{{ $tournament->id }}">
                    {{ $tournament->name }}
                </option>
            @endforeach
        </select>
    </div>

    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <!-- FORM -->
    <form method="POST" action="{{ route('squad.save') }}">
        @csrf

        <input type="hidden" name="tournament_id" id="tournament_id">

        <!-- PLAYERS SECTION -->
        <div id="playersSection">

            <div class="row g-3" id="playersContainer">
                <!-- AJAX players load here -->
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success px-4">
                    Save Squad
                </button>
            </div>

        </div>

    </form>

</div>

<script>
let maxPlayers = 11;

function loadPlayers() {
    let tournamentId = document.getElementById('tournamentSelect').value;

    if (!tournamentId) {
        document.getElementById('playersSection').style.display = "none";
        return;
    }

    document.getElementById('tournament_id').value = tournamentId;

    fetch(`/get-players/${tournamentId}`)
        .then(res => res.json())
        .then(data => {

            let html = "";

            data.players.forEach(player => {
                html += `
                <div class="col-6 col-md-3">

                    <div class="player-card" onclick="togglePlayer(this)">

                        <input type="checkbox" name="players[]" value="${player.id}">

                        <div class="player-name">🏏 ${player.name}</div>

                    </div>

                </div>`;
            });

            document.getElementById('playersContainer').innerHTML = html;
            document.getElementById('playersSection').style.display = "block";
            document.getElementById('count').innerText = 0;
        });
}

function togglePlayer(card) {
    let checkbox = card.querySelector('input');
    let checkedBoxes = document.querySelectorAll('input[name="players[]"]:checked');

    if (!checkbox.checked && checkedBoxes.length >= maxPlayers) {
        alert("❌ Only 11 players allowed!");
        return;
    }

    checkbox.checked = !checkbox.checked;
    card.classList.toggle('selected');

    updateCount();
}

function updateCount() {
    let count = document.querySelectorAll('input[name="players[]"]:checked').length;
    document.getElementById('count').innerText = count;
}
</script>

</body>
</html>