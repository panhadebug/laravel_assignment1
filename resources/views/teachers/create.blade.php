<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Teacher</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<div class="container mt-4">

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <strong>Whoops!</strong> Please fix the following errors:
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>


<div class="container mt-5">

    <!-- Page Title -->
    <div class="mb-4">
        <h2 class="fw-bold text-primary">
            <i class="bi bi-person-plus-fill"></i> Create New Teacher
        </h2>
    </div>

    <!-- Form Card -->
    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('teachers.store') }}" method="POST">
                @csrf

                <!-- Full Name -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text"
                           name="full_name"
                           class="form-control"
                           placeholder="Enter full name"
                           value="{{ old('full_name') }}"
                           required>
                </div>

                <!-- Gender -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">-- Select Gender --</option>
                        <option value="male" @selected(old('gender')=='male')>Male</option>
                        <option value="female" @selected(old('gender')=='female')>Female</option>
                    </select>
                </div>

                <!-- Degree -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Degree</label>
                    <input type="text"
                           name="degree"
                           class="form-control"
                           placeholder="Bachelor / Master / PhD"
                           value="{{ old('degree') }}"
                           required>
                </div>

                <!-- Telephone -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Telephone</label>
                    <input type="text"
                           name="tel"
                           class="form-control"
                           placeholder="+855..."
                           value="{{ old('tel') }}"
                           required>
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>

                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-save"></i> Save
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
