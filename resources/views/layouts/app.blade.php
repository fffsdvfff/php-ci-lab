<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EduTask')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
          rel="stylesheet">
          
<style>
    html {
        font-size: 14px;
    }

    .container {
        max-width: 1100px;
    }

    h1 {
        font-size: 1.8rem;
    }

    h2 {
        font-size: 1.5rem;
    }

    .card {
        max-width: 850px;
        margin: 0 auto;
    }

    .card-body {
        padding: 15px;
    }

    .mb-3 {
        margin-bottom: 10px !important;
    }

    .form-control,
    .form-select {
        padding: 5px 10px;
    }

    textarea.form-control {
        min-height: 70px;
        height: 70px;
    }

    .table th,
    .table td {
        padding: 7px 10px;
    }

    .navbar {
        padding: 8px 0;
    }
</style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                EduTask
            </a>

            <div class="navbar-nav me-auto">
                <a class="nav-link" href="{{ route('courses.index') }}">
                    Курси
                </a>

                <a class="nav-link" href="{{ route('assignments.index') }}">
                    Завдання
                </a>

                <a class="nav-link" href="{{ route('submissions.index') }}">
                    Роботи студентів
                </a>
            </div>
        </div>
    </nav>

    <div class="container">

        <!-- Flash-повідомлення -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button" class="btn-close"
                        data-bs-dismiss="alert" aria-label="Close">
                </button>
            </div>
        @endif

        <!-- Контент дочірніх сторінок -->
        @yield('content')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
