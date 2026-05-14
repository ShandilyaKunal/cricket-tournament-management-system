<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            background: #f5f6fa;
        }

        .card {
            border-radius: 15px;
        }

        @media (max-width: 576px) {
            .btn-group-mobile {
                flex-direction: column;
                gap: 10px;
            }

            .btn-group-mobile a,
            .btn-group-mobile button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            <div class="card shadow border-0 p-3 p-md-4">

                <div class="card-header bg-warning text-dark text-center rounded">
                    <h4 class="mb-0">Edit Match</h4>
                </div>

                <div class="card-body mt-3">

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="editForm" method="POST" action="/matches/{{ $match->id }}">
                        @csrf
                        @method('PUT')

                        <!-- Match Date -->
                        <div class="mb-3">
                            <label class="form-label">Match Date & Time</label>
                            <input type="datetime-local"
                                   name="match_date"
                                   class="form-control"
                                   value="{{ \Carbon\Carbon::parse($match->match_date)->format('Y-m-d\TH:i') }}"
                                   required>
                        </div>

                        <!-- Venue -->
                        <div class="mb-3">
                            <label class="form-label">Venue</label>
                            <input type="text"
                                   name="venue"
                                   class="form-control"
                                   value="{{ $match->venue }}"
                                   required>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex btn-group-mobile justify-content-between mt-4">

                            <a href="{{ url('/') }}" class="btn btn-secondary">
                                ← Back
                            </a>

                            <button type="submit" id="submitBtn" class="btn btn-warning">
                                <span id="btnText">Update Match</span>
                                <span id="spinner" class="spinner-border spinner-border-sm d-none"></span>
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
/* Loading Spinner */
document.getElementById('editForm').addEventListener('submit', function () {
    document.getElementById('btnText').classList.add('d-none');
    document.getElementById('spinner').classList.remove('d-none');
});
</script>

{{-- SweetAlert success (FIXED for Laravel Blade) --}}
@if (session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Updated!',
    text: "{{ session('success') }}",
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif

</body>
</html>