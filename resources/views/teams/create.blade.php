<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">Add Team</h4>
                </div>

                <div class="card-body">

                    {{-- ✅ Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="teamForm" method="POST" action="{{ route('teams.store') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Team Name -->
                        <div class="mb-3">
                            <label class="form-label">Team Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter team name" required>
                        </div>

                        <!-- Tournament -->
                        <div class="mb-3">
                            <label class="form-label">Select Tournament</label>
                            <select name="tournament_id" class="form-select" required>
                                <option value="">Choose Tournament</option>
                                @foreach($tournaments as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Logo Upload + Preview -->
                        <div class="mb-3">
                            <label class="form-label">Team Logo</label>
                            <input type="file" name="logo" class="form-control" onchange="previewImage(event)">

                            <div class="mt-3 text-center">
                                <img id="preview" src="" style="max-width:100px; display:none;" class="rounded shadow"/>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('teams.index') }}" class="btn btn-secondary">
                                ← Back
                            </a>

                            <button type="submit" id="submitBtn" class="btn btn-success">
                                <span id="btnText">+ Add Team</span>
                                <span id="spinner" class="spinner-border spinner-border-sm d-none"></span>
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- ✅ SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
/* ✅ Image Preview */
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('preview');
        output.src = reader.result;
        output.style.display = 'block';
    }
    reader.readAsDataURL(event.target.files[0]);
}

/* ✅ Loading Spinner */
document.getElementById('teamForm').addEventListener('submit', function() {
    document.getElementById('btnText').classList.add('d-none');
    document.getElementById('spinner').classList.remove('d-none');
});

/* ✅ Success Alert */
if(session('success'))
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: "{{ session('success') }}",
    timer: 2000,
    showConfirmButton: false
});
</script>