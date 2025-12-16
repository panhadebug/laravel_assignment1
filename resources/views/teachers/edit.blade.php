<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Teacher</title>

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
            <i class="bi bi-pencil-square"></i> Edit Teacher
        </h2>
    </div>

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Edit Form Card -->
    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('teachers.update', $teacher) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Full Name -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text"
                           name="full_name"
                           class="form-control"
                           value="{{ old('full_name', $teacher->full_name) }}"
                           required>
                </div>

                <!-- Gender -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">-- Select Gender --</option>
                        <option value="male" @selected(old('gender', $teacher->gender) == 'male')>Male</option>
                        <option value="female" @selected(old('gender', $teacher->gender) == 'female')>Female</option>
                    </select>
                </div>

                <!-- Degree -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Degree</label>
                    <input type="text"
                           name="degree"
                           class="form-control"
                           value="{{ old('degree', $teacher->degree) }}"
                           required>
                </div>

                <!-- Telephone -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Telephone</label>
                    <input type="text"
                           name="tel"
                           class="form-control"
                           value="{{ old('tel', $teacher->tel) }}"
                           required>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>

                    <button type="submit" class="btn btn-warning px-4">
                        <i class="bi bi-save"></i> Update
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
