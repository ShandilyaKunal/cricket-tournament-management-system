<!DOCTYPE html>
<html>
<head>
    <title>All Matches</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        /* Header */
        .page-header {
            background: #fff;
            padding: 15px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        /* Card */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
        }

        /* Hover */
        .table tbody tr:hover {
            background: #f1f5ff;
        }

        /* Status badges */
        .badge-upcoming { background: #0d6efd; }
        .badge-live { background: #dc3545; }
        .badge-completed { background: #198754; }

        .btn {
            border-radius: 8px;
        }

        /* 📱 MOBILE FIX */
        @media(max-width:768px){

            .page-header {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

            .page-header h4 {
                font-size: 18px;
            }

            .page-header .btn {
                width: 100%;
            }

            /* Table scroll */
            .table-responsive {
                overflow-x: auto;
            }

            /* Buttons wrap */
            td.d-flex {
                flex-wrap: wrap;
                gap: 5px;
            }

            .btn-sm {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- 🔷 HEADER -->
    <div class="page-header d-flex justify-content-between align-items-center mb-4">

        <h4 class="fw-bold m-0">🏏 All Matches</h4>

        <a href="{{ route('matches.create') }}" class="btn btn-success">
            + Create Match
        </a>

    </div>

    <!-- 🔔 SUCCESS -->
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

    <!-- 📦 CARD -->
    <div class="card">
        <div class="card-body p-3">

            <div class="table-responsive">

                <table class="table table-hover align-middle text-center mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th>Team 1</th>
                            <th>Team 2</th>
                            <th>Match Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($matches as $match)
                        <tr>

                            <!-- Teams -->
                            <td class="fw-semibold">
                                {{ $match->team1->name }}
                            </td>

                            <td class="fw-semibold">
                                {{ $match->team2->name }}
                            </td>

                            <!-- Date -->
                            <td>
                                {{ \Carbon\Carbon::parse($match->match_date)->format('d M Y, h:i A') }}
                            </td>

                            <!-- Status -->
                            <td>
                                @if($match->status == 'upcoming')
                                    <span class="badge badge-upcoming">Upcoming</span>
                                @elseif($match->status == 'live')
                                    <span class="badge badge-live">Live</span>
                                @else
                                    <span class="badge badge-completed">Completed</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="d-flex justify-content-center gap-1">

                                <a href="{{ route('matches.edit', $match->id) }}"
                                   class="btn btn-primary btn-sm">
                                    📅 Set
                                </a>

                                <a href="{{ route('score.live', $match->id) }}"
                                   class="btn btn-warning btn-sm">
                                    🏏 Score
                                </a>
                                <!-- 📊 SCORECARD -->
                                <a href="{{ route('score.card', $match->id) }}"
                                   class="btn btn-success btn-sm">
                                    <i class="bi bi-bar-chart"></i> Card
                                </a>
                                <a href="{{ route('match.control', $match->id) }}"
                                    class="btn btn-primary btn-sm">
                                    🎯 Control
                                </a>
                            </td>

                        </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

</body>
</html>