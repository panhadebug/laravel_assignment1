<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Detail</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- Page Title -->
    <div class="mb-4">
        <h2 class="fw-bold text-primary">
            <i class="bi bi-person-badge-fill"></i> Teacher Detail
        </h2>
    </div>

    <!-- Detail Card -->
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-3 fw-semibold text-muted">Full Name</div>
                <div class="col-md-9">{{ $teacher->full_name }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 fw-semibold text-muted">Gender</div>
                <div class="col-md-9">
                    <span class="badge bg-info text-dark text-capitalize">
                        {{ $teacher->gender }}
                    </span>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 fw-semibold text-muted">Degree</div>
                <div class="col-md-9">{{ $teacher->degree }}</div>
            </div>

            <div class="row mb-4">
                <div class="col-md-3 fw-semibold text-muted">Telephone</div>
                <div class="col-md-9">{{ $teacher->tel }}</div>
            </div>

            <!-- Actions -->
            <div class="d-flex justify-content-between">
                <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>

                <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-warning">
                    <i class="bi bi-pencil-square"></i> Edit
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>
