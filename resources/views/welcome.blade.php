<!DOCTYPE html>
<html>
<head>
    <title>Cricket Tournament</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
html, body {
    height: 100%;
    margin: 0;
    scroll-behavior: smooth;
    transition: background 0.3s, color 0.3s;
}

/* Body spacing */
.main-body {
    padding-top: 56px;
}
/* match section */
.matches-section {
    background: #f8f9fa;
    transition: 0.3s;
}

body.dark-mode .matches-section {
    background: #0f172a;
    color: #fff;
}

/* 📱 Mobile spacing */
@media(max-width:991px){
    body {
        padding-bottom: 60px;
    }
}

/* 🌙 DARK MODE */
body.dark-mode {
    background: #0f172a;
    color: #fff;
}

/* Sections */
section {
    min-height: auto;
    padding: 60px 0;
    display: flex;
    align-items: center;
}

/* Scroll fix for mobile */
@media(max-width:768px){
    body {
        scroll-snap-type: none;
    }
}

/* 🔝 TOP NAVBAR */
.navbar.fixed-top {
    top: 0;
    bottom: auto;
    width: 100%;
    z-index: 1000;
}

/* Default navbar (desktop) */
.navbar {
    width: 100%;
    z-index: 999;
}

/* 📱 BOTTOM NAVBAR */
.bottom-nav {
    display: none;
}

/* Mobile view */
@media(max-width:991px){

    .bottom-nav {
        display: block;
        position: fixed;
        bottom: 0;
        width: 100%;
        z-index: 999;
        padding: 5px 0;
    }

    .bottom-nav .nav-link {
        font-size: 12px;
        text-align: center;
        color: #fff;
    }

    .bottom-nav .nav-link.active {
        color: #198754;
    }
}

/* 🔥 SIDEBAR */
.sidebar {
    position: fixed;
    right: -260px;
    top: 56px;
    width: 260px;
    height: 100%;
    background: linear-gradient(180deg,#000,#1f2937);
    color: white;
    z-index: 1000;
    transition: 0.4s ease;
}

.sidebar.active {
    right: 0;
}

/* Mobile sidebar full width */
@media(max-width:768px){
    .sidebar {
        width: 100%;
        right: -100%;
    }
    .sidebar.active {
        right: 0;
    }
}

.sidebar .nav-link {
    color: #ddd;
    padding: 12px;
    border-radius: 8px;
    transition: 0.3s;
}

.sidebar .nav-link:hover,
.sidebar .nav-link.active {
    background: #198754;
    color: #fff;
    transform: translateX(-5px);
}

/* Toggle icon */
.toggle-btn {
    cursor: pointer;
    font-size: 22px;
    color: white;
}

/* Cards dark mode */
.dark-mode .card {
    background: #1e293b;
    color: white;
}

/* Franchise cards */
.franchise-card {
    transition: 0.3s;
}
.franchise-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* Player cards */
.player-card {
    transition: 0.3s;
}
.player-card:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

/* Match cards */
.match-card {
    border-radius: 12px;
    transition: 0.3s ease-in-out;
}
.match-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.2);
}

/* 🔴 LIVE blinking */
.blink {
    animation: blinkAnim 1s infinite;
}
@keyframes blinkAnim {
    0% { opacity: 1; }
    50% { opacity: 0.3; }
    100% { opacity: 1; }
}

/* Images responsive */
img {
    max-width: 100%;
    height: auto;
}

/* 📱 Font size mobile */
@media(max-width:768px){
    h1 { font-size: 24px; }
    h2 { font-size: 20px; }
}

/* Bottom nav text layout */
@media(max-width:991px){
    .bottom-nav .nav-link {
        display: flex;
        flex-direction: column;
        font-size: 11px;
    }
}
/* Desktop menu styling */
@media(min-width:992px){

    .navbar-nav {
        align-items: center;
    }

    .navbar-nav .nav-link {
        color: #fff;
        font-size: 15px;
    }

    .navbar-nav .nav-link:hover {
        color: #198754;
    }

    /* Hide bottom navbar */
    .bottom-nav {
        display: none !important;
    }
}
.match-tabs .nav-link {
    font-size: 15px;
    padding: 8px 18px;
    border-radius: 20px;
    margin: 0 5px;
    transition: 0.3s;
}

/* 🔥 MOBILE */
@media (max-width: 768px) {
    .match-tabs .nav-link {
        font-size: 12px;
        padding: 5px 10px;
        margin: 2px;
    }
}

/* 📱 VERY SMALL MOBILE */
@media (max-width: 480px) {
    .match-tabs .nav-link {
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 15px;
    }
}
.dropdown-menu {
    max-height: 300px;
    overflow-y: auto;
}
</style>
</head>

<body class="main-body">

<!-- 🔝 NAVBAR -->
<nav class="navbar navbar-dark bg-dark fixed-top">
    <div class="container d-flex align-items-center">

        <!-- LEFT: LOGO -->
        <a class="navbar-brand text-success fw-bold" href="#">
            🏏 Cricket System
        </a>
        
<div class="d-flex align-items-center ms-auto">
        <!-- CENTER: MENU (DESKTOP ONLY) -->
        <ul class="navbar-nav d-none d-lg-flex flex-row gap-3 me-4">

            <li class="nav-item">
                <a href="#home" class="nav-link">Home</a>
            </li>

            <li class="nav-item">
                <a href="#tournaments" class="nav-link">Tournaments</a>
            </li>

            <li class="nav-item">
                <a href="#matches" class="nav-link">Matches</a>
            </li>

            <li class="nav-item">
                <a href="#teams" class="nav-link">Teams</a>
            </li>

        </ul>

        <!-- RIGHT: ICONS -->
        <!--<div class="d-flex align-items-center">-->
            @if(session('franchise_id') || auth()->check())
            @auth
        @if(auth()->user()->role === 'admin')
            <ul class="nav flex-row gap-3 me-3">
            <li class="nav-item dropdown me-3">

    <a class="nav-link position-relative" href="#" data-bs-toggle="dropdown">
        <i class="bi bi-bell-fill"></i>

        <!-- 🔴 COUNT -->
        @if(isset($pendingFranchises) && $pendingFranchises->count())
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $pendingFranchises->count() }}
            </span>
        @endif
    </a>

    <!-- 🔽 DROPDOWN -->
    <ul class="dropdown-menu dropdown-menu-end shadow" style="width:300px;">

        <li class="dropdown-header fw-bold">Pending Requests</li>

        @forelse($pendingFranchises as $f)

        <li class="px-3 py-2 border-bottom">

            <div class="d-flex align-items-center justify-content-between">

                <div>
                    <strong>{{ $f->name }}</strong><br>
                    <small class="text-muted">{{ $f->email }}</small>
                </div>

                <!-- ✅ APPROVE -->
                <form action="{{ route('franchise.approve', $f->id) }}"
                      method="POST"
                      class="approveForm ms-2">
                    @csrf
                    <button class="btn btn-success btn-sm">
                        ✓
                    </button>
                </form>

            </div>

        </li>

        @empty
            <li class="text-center py-3 text-muted">
                No pending requests
            </li>
        @endforelse

    </ul>
</li></ul>@endif
            @endauth
@endif

            <i class="bi bi-moon toggle-btn me-3" onclick="toggleDarkMode()"></i>

            @if(session('franchise_id') || auth()->check())
                <i class="bi bi-list toggle-btn" onclick="toggleSidebar()"></i>
            @else
                <a href="/login-select" class="btn btn-success btn-sm">Login</a>
            @endif

        </div>

    </div>
</nav>
<!-- 📱 BOTTOM NAVBAR -->
<nav class="navbar navbar-dark bg-dark bottom-nav">
    <div class="container">

        <ul class="navbar-nav d-flex flex-row justify-content-around w-100 text-center">

            <li class="nav-item">
                <a href="#home" class="nav-link nav-scroll">🏠<br>Home</a>
            </li>

            <li class="nav-item">
                <a href="#tournaments" class="nav-link nav-scroll">🏆<br>Tournaments</a>
            </li>

            <li class="nav-item">
                <a href="#matches" class="nav-link nav-scroll">📅<br>Matches</a>
            </li>

            <li class="nav-item">
                <a href="#teams" class="nav-link nav-scroll">👥<br>Teams</a>
            </li>

        </ul>

    </div>
</nav>

<!-- 🔥 SIDEBAR -->
@if(session('franchise_id') || auth()->check())
<div id="sidebar" class="sidebar">

    <div class="text-center border-bottom pb-3 mt-3">
        @if(session('franchise_id'))
            <h5>🏏 {{ session('franchise_name') }}</h5>
        @else
            <h5>👑 Admin Panel</h5>
        @endif
    </div>

    <ul class="nav flex-column mt-3 px-3">

        <!-- 🏏 FRANCHISE -->
        @if(session('franchise_id'))

            <li class="nav-item mb-2">
                <a href="{{ route('players.index', session('franchise_id')) }}" class="nav-link">
                    <i class="bi bi-people-fill me-2"></i> Players
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('players.create', session('franchise_id')) }}" class="nav-link">
                    <i class="bi bi-person-plus-fill me-2"></i> Add Player
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="#tournaments" class="nav-link nav-scroll">
                    <i class="bi bi-trophy-fill me-2"></i> Tournaments
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('squad.select') }}" class="nav-link">
                    <i class="bi bi-check2-square me-2"></i> Select Squad
                </a>
            </li>

            <li class="nav-item mt-4">
                <a href="/franchise/logout" class="btn btn-danger w-100">
                    Logout
                </a>
            </li>

        @endif

        <!-- 👑 ADMIN -->
        @auth
        @if(auth()->user()->role === 'admin')

            <li class="nav-item mb-2">
                <a href="/tournaments" class="nav-link">
                    <i class="bi bi-trophy me-2"></i> Manage Tournaments
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/matches" class="nav-link">
                    <i class="bi bi-calendar-event me-2"></i> Matches
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('franchises.index') }}" class="nav-link">
                    <i class="bi bi-list-check me-2"></i> View Franchises
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('franchise.register') }}" class="nav-link">
                    <i class="bi bi-person-plus me-2"></i> Add Franchise
                </a>
            </li>

            <li class="nav-item mt-4">
                <form action="/logout" method="POST">
                    @csrf
                    <button class="btn btn-danger w-100">Logout</button>
                </form>
            </li>

        @endif
        @endauth

    </ul>
</div>
@endif

<!-- 🎯 HERO -->
<section id="home" class="text-center text-white py-5" style="background: linear-gradient(90deg,#198754,#14532d);">
    <div class="container">
        <h1 class="display-4 fw-bold">Cricket Tournament Management</h1>
        <p class="lead">Manage teams, matches, scores & live streaming</p>

        <a href="#matches" class="btn btn-light me-2">View Matches</a>
        <a href="#live" class="btn btn-danger">Watch Live 🔴</a>
    </div>
</section>

<!-- 🏆 TOURNAMENTS -->
<section id="tournaments" class="py-5">
    <div class="container">
        <h2 class="mb-4 fw-bold">Tournaments</h2>

        <div class="row">
            @forelse($tournaments as $t)
                <div class="col-12 col-sm-6 col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">

                            <h5 class="card-title text-success">{{ $t->name }}</h5>
                            <p>{{ $t->location }}</p>
                            <span class="badge bg-warning text-dark">
                                {{ strtoupper($t->format) }}
                            </span>

                        </div>
                    </div>
                </div>
            @empty
                <p>No tournaments found</p>
            @endforelse
        </div>
    </div>
</section>
<!-- 📅 IPL DYNAMIC MATCH SYSTEM -->
<section id="matches" class="py-5 matches-section">
    <div class="container">

        <h2 class="fw-bold mb-4">🏏 Matches</h2>

        <!-- NAV TABS -->
        <ul class="nav nav-pills justify-content-center mb-4 match-tabs">

            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#upcoming">
                    🟡 Upcoming ({{ $upcomingMatches->count() }})
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#live">
                    🔴 Live ({{ $liveMatches->count() }})
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#completed">
                    🟢 Completed ({{ $completedMatches->count() }})
                </button>
            </li>

        </ul>

        <!-- TAB CONTENT -->
        <div class="tab-content">

            <!-- 🟡 UPCOMING -->
            <div class="tab-pane fade show active" id="upcoming">
                <div class="row">

                    @forelse($upcomingMatches as $match)
                    <div class="col-12 col-sm-6 col-md-4 mb-4">

                        <div class="card match-card shadow-sm"
                             style="cursor:pointer"
                             data-bs-toggle="modal"
                             data-bs-target="#matchModal"
                             onclick="showMatchDetails(js($match), 'upcoming')">

                            <div class="card-header bg-dark text-white text-center">
                                {{ \Carbon\Carbon::parse($match->match_date)->format('d M Y, h:i A') }}
                            </div>

                            <div class="card-body text-center">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>
                                        @if($match->team1 && $match->team1->logo)
                                        <img src="/uploads/franchises/{{ $match->team1->logo}}" width="50">
                                        @else
                                        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center mx-auto mb-2"
                                             style="width:40px;height:40px;">
                                            🏏
                                        </div>
                                        @endif
                                        <h6>{{ $match->team1->name ?? '🏏' }}</h6>
                                    </div>

                                    <div class="fw-bold">VS</div>

                                    <div>
                                        <img src="/uploads/franchises/{{ $match->team2->logo ?? '' }}" width="50">
                                        <h6>{{ $match->team2->name ?? '🏏' }}</h6>
                                    </div>

                                </div>

                                <p class="text-muted mt-2">📍 {{ $match->venue ?? 'TBD' }}</p>

                                <span class="badge bg-warning text-dark">Upcoming</span>

                            </div>

                        </div>

                    </div>
                    @empty
                        <p class="text-center">No upcoming matches</p>
                    @endforelse

                </div>
            </div>

            <!-- 🔴 LIVE -->
            <div class="tab-pane fade" id="live">
                <div class="row">

                    @forelse($liveMatches as $match)
                    <div class="col-12 col-sm-6 col-md-4 mb-4">

                        <div class="card match-card border-danger shadow"
                             style="cursor:pointer"
                             data-bs-toggle="modal"
                             data-bs-target="#matchModal"
                             onclick="showMatchDetails(js($match), 'live')">

                            <div class="card-header bg-danger text-white text-center">
                                🔴 LIVE MATCH
                            </div>

                            <div class="card-body text-center">

                                <h6>{{ $match->team1->name ?? '' }} VS {{ $match->team2->name ?? '' }}</h6>

                                <p class="text-muted">📍 {{ $match->venue ?? '' }}</p>

                                <span class="badge bg-danger">Live</span>

                            </div>

                        </div>

                    </div>
                    @empty
                        <p class="text-center">No live matches</p>
                    @endforelse

                </div>
            </div>

            <!-- 🟢 COMPLETED -->
            <div class="tab-pane fade" id="completed">
                <div class="row">

                    @forelse($completedMatches as $match)
                    <div class="col-12 col-sm-6 col-md-4 mb-4">

                        <div class="card match-card border-success shadow-sm"
                             style="cursor:pointer"
                             data-bs-toggle="modal"
                             data-bs-target="#matchModal"
                             onclick="showMatchDetails(js($match), 'completed')">

                            <div class="card-header bg-success text-white text-center">
                                ✔ MATCH COMPLETED
                            </div>

                            <div class="card-body text-center">

                                <h6>{{ $match->team1->name ?? '' }} VS {{ $match->team2->name ?? '' }}</h6>

                                <p class="text-muted">📍 {{ $match->venue ?? '' }}</p>

                                <span class="badge bg-success">Completed</span>

                            </div>

                        </div>

                    </div>
                    @empty
                        <p class="text-center">No completed matches</p>
                    @endforelse

                </div>
            </div>

        </div>
    </div>
</section>

<!-- 👥 TEAMS (FRANCHISE BASED) -->
<section id="teams" class="py-5">
    <div class="container">
        <h2 class="mb-4 fw-bold">Teams</h2>

        <div class="row">
            @forelse($franchises as $franchise)
                <div class="col-6 col-md-3 mb-3">

                    <!-- CLICKABLE CARD -->
                    <div class="card text-center shadow-sm h-100 franchise-card"
                         data-bs-toggle="modal"
                         data-bs-target="#playersModal{{ $franchise->id }}"
                         style="cursor:pointer; transition:0.3s;">

                        <div class="card-body">

                            @if($franchise->logo)
                                <img src="/uploads/franchises/{{ $franchise->logo }}"
                                     width="60" height="60"
                                     class="rounded-circle mb-2">
                            @else
                                <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center mx-auto mb-2"
                                     style="width:60px;height:60px;">
                                    🏏
                                </div>
                            @endif

                            <h6 class="fw-bold">{{ $franchise->name }}</h6> 

                        </div>
                    </div>
                </div>

                <!-- MODAL FOR EACH FRANCHISE -->
                <div class="modal fade" id="playersModal{{ $franchise->id }}" tabindex="-1">
                    <div class="modal-dialog modal-fullscreen-sm-down modal-lg modal-dialog-centered">
                        <div class="modal-content">

                            <div class="modal-header bg-dark text-white">
                                <h5 class="modal-title">
                                    {{ $franchise->name }} - Squad
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">

                                <div class="row g-3">

                                    @forelse($franchise->players as $player)
                                        <div class="col-md-4">
                                            <div class="card text-center shadow-sm player-card">

                                                <div class="card-body">

                                                    @if($player->image)
                                                        <img src="/players/{{ $player->image }}"
                                                             class="rounded-circle mb-2"
                                                             width="70" height="70">
                                                    @else
                                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-2"
                                                             style="width:70px;height:70px;">
                                                            👤
                                                        </div>
                                                    @endif

                                                    <h6 class="fw-bold mb-0">{{ $player->name }}</h6>
                                                    <small class="text-muted">
                                                        {{ $player->role ?? 'Player' }}
                                                    </small>

                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-center">No players found in this franchise</p>
                                    @endforelse

                                </div>

                            </div>

                        </div>
                    </div>
                </div>

            @empty
                <p>No franchises found</p>
            @endforelse
        </div>
    </div>
</section>

<!-- 📞 FOOTER -->
<footer class="bg-dark text-white text-center p-3">
    <p class="mb-0">© 2026 Cricket Tournament System</p>
</footer>

<!-- 🔥 SCRIPT -->
<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("active");
}

/* 🌙 DARK MODE */
function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");
}

/* 🔥 ACTIVE SECTION HIGHLIGHT */
const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll(".nav-scroll");

window.addEventListener("scroll", () => {
    let current = "";

    sections.forEach(section => {
        const sectionTop = section.offsetTop - 100;
        if (pageYOffset >= sectionTop) {
            current = section.getAttribute("id");
        }
    });

    navLinks.forEach(link => {
        link.classList.remove("active");
        if (link.getAttribute("href") === "#" + current) {
            link.classList.add("active");
        }
    });
});
function showMatchDetails(match, type) {

    let html = `
        <div class="text-center">

            <h4>${match.team1.name} VS ${match.team2.name}</h4>

            <p class="text-muted">📍 ${match.venue ?? 'TBD Stadium'}</p>

            <hr>

            <div class="row">

                <div class="col-md-6">
                    <h5>${match.team1.name}</h5>
                    <p>Runs: ${match.score?.team1_runs ?? 0}</p>
                    <p>Wickets: ${match.score?.team1_wickets ?? 0}</p>
                </div>

                <div class="col-md-6">
                    <h5>${match.team2.name}</h5>
                    <p>Runs: ${match.score?.team2_runs ?? 0}</p>
                    <p>Wickets: ${match.score?.team2_wickets ?? 0}</p>
                </div>

            </div>

            <hr>

            <span class="badge bg-primary text-uppercase">${type}</span>

        </div>
    `;

    document.getElementById('matchDetailsBody').innerHTML = html;
}
document.querySelectorAll('.approveForm').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Approve Request?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, approve'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>

</body>
</html>