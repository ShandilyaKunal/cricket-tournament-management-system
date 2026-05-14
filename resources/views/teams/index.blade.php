<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<style>
/* 🌟 Page background */
body {
    background: #f4f6f9;
}

/* 🌟 Header card */
.page-header {
    background: white;
    padding: 15px 20px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

/* 🌟 Table card */
.card {
    border: none;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
}

/* 🌟 Table hover effect */
.table tbody tr:hover {
    background: #f1f5ff;
    transition: 0.2s;
}

/* 🌟 Team logo */
.team-logo {
    width: 45px;
    height: 45px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #ddd;
}

/* 🌟 Buttons */
.btn-success {
    border-radius: 8px;
    font-weight: 500;
}

.btn-secondary {
    border-radius: 8px;
}
</style>

<div class="container mt-4">

    <!-- 🔷 HEADER -->
    <div class="page-header d-flex justify-content-between align-items-center mb-4">

        <a href="{{ url('/') }}" class="btn btn-secondary">
            ← Back
        </a>

        <h4 class="fw-bold m-0">🏏 Teams Management</h4>

        <a href="{{ route('teams.create') }}" class="btn btn-success">
            + Add Team
        </a>

    </div>

    <!-- 🔔 SUCCESS ALERT -->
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

            <table id="teamTable" class="table table-hover align-middle text-center mb-0">

                <thead class="table-dark">
                    <tr>
                        <th>Logo</th>
                        <th>Team Name</th>
                        <th>Tournament</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($teams as $team)
                    <tr>

                        <!-- Logo -->
                        <td>
                            @if($team->logo)
                                <img src="/logos/{{ $team->logo }}" class="team-logo">
                            @endif
                        </td>

                        <!-- Name -->
                        <td class="fw-semibold">{{ $team->name }}</td>

                        <!-- Tournament -->
                        <td>
                            <span class="badge bg-primary px-3 py-2">
                                {{ $team->tournament->name }}
                            </span>
                        </td>

                        <!-- Action -->
                        <td>

                            <form id="delete-form-{{ $team->id }}"
                                  action="{{ route('teams.destroy', $team->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="button"onclick="confirmDelete({{ $team->id }})"
                                        class="btn btn-danger btn-sm px-3">
                                    🗑 Delete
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

<!-- 🔥 SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#teamTable').DataTable({
        pageLength: 5,
        language: {
            search: "🔍 Search Teams:",
            lengthMenu: "Show _MENU_ teams"
        }
    });
});

/* Delete Confirm */
function confirmDelete(id) {
    Swal.fire({
        title: 'Delete Team?',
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