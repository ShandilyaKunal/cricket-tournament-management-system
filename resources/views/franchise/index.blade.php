<!DOCTYPE html>
<html>
<head>
    <title>Franchises</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: #f4f6f9;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        table img {
            border-radius: 50%;
            object-fit: cover;
        }

        /* Mobile Fix */
        @media (max-width: 576px) {
            .page-header {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

            .page-header a {
                width: 100%;
            }

            .table-responsive {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<div class="container py-4">

    <!-- HEADER -->
    <div class="page-header mb-3">
        <h3 class="fw-bold">🏏 All Franchises</h3>

        <a href="{{ route('franchise.register') }}" class="btn btn-success">
            + Add Franchise
        </a>
    </div>

    <!-- SUCCESS -->
    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: "{{ session('success') }}",
            timer: 2000,
            showConfirmButton: false
        });
    </script>
    @endif

    <!-- TABLE CARD -->
    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table id="franchiseTable" class="table table-bordered table-hover text-center align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Logo</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($franchises as $f)
                    <tr>
                        <td>{{ $f->id }}</td>

                        <td>
                            @if($f->logo)
                                <img src="/uploads/franchises/{{ $f->logo }}" width="45" height="45">
                            @else
                                -
                            @endif
                        </td>

                        <td class="fw-semibold">{{ $f->name }}</td>
                        <td>{{ $f->email }}</td>
                        <td>{{ $f->created_at->format('d M Y') }}</td>

                        <td>
                            <form action="{{ route('franchise.delete', $f->id) }}"
                                  method="POST"
                                  class="deleteForm d-inline">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    Delete
                                </button>

                            </form>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="6">No franchises found</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#franchiseTable').DataTable({
        pageLength: 5,
        responsive: true,
        lengthMenu: [5, 10, 25, 50],
        language: {
            search: "🔍 Search:",
            paginate: {
                next: "Next ➡",
                previous: "⬅ Prev"
            }
        }
    });
});
</script>

<!-- DELETE CONFIRM -->
<script>
document.querySelectorAll('.deleteForm').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Delete Franchise?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete!'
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