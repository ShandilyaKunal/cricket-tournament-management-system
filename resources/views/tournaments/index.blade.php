<!DOCTYPE html>
<html>
<head>
    <title>Tournament Dashboard</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTable -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        /* Header */
        .page-header {
            background: #ffffff;
            padding: 15px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        /* Card */
        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
        }

        /* Table hover */
        .table tbody tr:hover {
            background: #f1f5ff;
        }

        .btn {
            border-radius: 8px;
        }

        .badge {
            padding: 6px 10px;
            font-size: 12px;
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

            /* Buttons full width */
            .page-header .btn {
                width: 100%;
            }

            /* Table scroll */
            .table-responsive {
                overflow-x: auto;
            }

            /* Action buttons wrap */
            td.d-flex {
                flex-wrap: wrap;
                gap: 5px;
            }
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- 🔷 HEADER -->
    <div class="page-header d-flex justify-content-between align-items-center mb-4">

        <a href="{{ url('/') }}" class="btn btn-secondary">
            ← Back
        </a>

        <h4 class="fw-bold m-0">🏆 Tournament Dashboard</h4>

        <a href="{{ route('tournaments.create') }}" class="btn btn-success">
            + Add Tournament
        </a>

    </div>

    <!-- 🔔 SUCCESS TOAST -->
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

    <!-- 📦 TABLE CARD -->
    <div class="card">
        <div class="card-body p-3">

            <!-- ✅ IMPORTANT FOR MOBILE -->
            <div class="table-responsive">

                <table id="tournamentTable" class="table table-hover align-middle text-center mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Location</th>
                            <th>Format</th>
                            <th>Teams</th>
                            <th>Matches</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($tournaments as $t)
                        <tr>

                            <td class="fw-semibold">{{ $t->name }}</td>

                            <td>{{ $t->location }}</td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ strtoupper($t->format) }}
                                </span>
                            </td>

                            <td>{{ $t->teams->count() }}</td>
                            <td>{{ $t->matches->count() }}</td>

                            <td class="d-flex justify-content-center gap-1">

                                @if($t->matches->count() > 0)
                                    <button class="btn btn-secondary btn-sm" disabled>
                                        Generated
                                    </button>
                                @else
                                    <a href="{{ route('generate.matches', $t->id) }}"
                                       class="btn btn-primary btn-sm">
                                        ⚡
                                    </a>
                                @endif

                                <a href="{{ route('tournaments.edit', $t->id) }}"
                                   class="btn btn-warning btn-sm">
                                    ✏️
                                </a>

                                <form id="delete-form-{{ $t->id }}"
                                      action="{{ route('tournament.destroy', $t->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="button"onclick="confirmDelete({{ $t->id }})"
                                            class="btn btn-danger btn-sm">
                                        🗑
                                    </button>
                                </form>

                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

<!-- 🔥 SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#tournamentTable').DataTable({
        pageLength: 5,
        responsive: true,
        language: {
            search: "🔍 Search:",
            lengthMenu: "Show _MENU_ records"
        }
    });
});

/* Delete */
function confirmDelete(id) {
    Swal.fire({
        title: 'Delete Tournament?',
        text: "This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Delete'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>

</body>
</html>