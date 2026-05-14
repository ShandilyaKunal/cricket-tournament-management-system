<!DOCTYPE html>
<html>
<head>
    <title>Add Player</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { background: #f4f6f9; }

        .card-box {
            max-width: 650px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }

        label { font-weight: 600; margin-top: 10px; }

        .preview-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
            margin-top: 10px;
            border: 3px solid #0d6efd;
        }

        .btn-submit {
            width: 100%;
            margin-top: 15px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container py-4">

    <div class="card-box">

        <h3 class="text-center mb-3">🏏 Add Player</h3>
        <p class="text-center text-muted">Team: <b>{{ $team->name }}</b></p>

        <form id="playerForm" enctype="multipart/form-data">

            @csrf

            <!-- NAME -->
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>

            <!-- AGE -->
            <label>Age</label>
            <input type="number" name="age" class="form-control" required>

            <!-- ROLE -->
            <label>Role</label>
            <select name="role" class="form-select" required>
                <option value="">Select Role</option>
                <option value="Batsman">Batsman</option>
                <option value="Bowler">Bowler</option>
                <option value="All Rounder">All Rounder</option>
                <option value="Wicket-Keeper">Wicket Keeper</option>
            </select>

            <!-- AADHAAR -->
            <label>Aadhaar Number</label>
            <input type="text" name="aadhaar_number"
                   class="form-control"
                   maxlength="12"
                   pattern="\d{12}"
                   required>

            <!-- MOBILE -->
            <label>Mobile Number</label>
            <input type="text" name="mobile_number"
                   class="form-control"
                   maxlength="10"
                   pattern="\d{10}"
                   required>

            <!-- DESCRIPTION -->
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>

            <!-- IMAGE -->
            <label>Player Image</label>
            <input type="file" name="image" class="form-control" id="imageInput">

            <img id="preview" class="preview-img d-none">

            <!-- BUTTON -->
            <button type="submit" class="btn btn-success btn-submit">
                🚀 Save Player
            </button>

        </form>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
/* =========================
   IMAGE PREVIEW
========================= */
document.getElementById('imageInput').addEventListener('change', function(e) {
    let reader = new FileReader();
    reader.onload = function() {
        let preview = document.getElementById('preview');
        preview.src = reader.result;
        preview.classList.remove('d-none');
    }
    reader.readAsDataURL(e.target.files[0]);
});


/* =========================
   AJAX FORM SUBMIT
========================= */
$('#playerForm').submit(function(e){
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "{{ route('players.store', $team->id) }}",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,

        success: function(res){
            Swal.fire({
                icon: 'success',
                title: 'Player Added!',
                text: 'Successfully saved',
                timer: 2000,
                showConfirmButton: false
            });

            $('#playerForm')[0].reset();
            $('#preview').addClass('d-none');
        },

        error: function(){
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Something went wrong'
            });
        }
    });
});
</script>

</body>
</html>