<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Enrollment System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        html {
            scroll-behavior: smooth; /* Smooth scroll */
        }

        body {
            font-family: 'Segoe UI', sans-serif;
        }

        /* NAVBAR */
        .navbar {
            background: rgba(13, 110, 253, 0.95);
        }

        .navbar-brand {
            font-weight: 700;
        }

        .nav-link {
            color: #fff !important;
            font-weight: 500;
        }

        .nav-link:hover {
            text-decoration: underline;
        }

        /* HERO */
        .hero {
            height: 100vh;
            background:
                linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                url('https://images.unsplash.com/photo-1523240795612-9a054b0db644') center/cover no-repeat;
            color: #fff;
        }

        .hero h1 {
            font-weight: 700;
        }

        /* SECTIONS */
        .section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            color: #fff;
            position: relative;
        }

        .overlay {
            background: rgba(0,0,0,0.65);
            position: absolute;
            inset: 0;
        }

        .section-content {
            position: relative;
            z-index: 2;
        }

        /* BACKGROUNDS */
        #students {
            background: url('https://images.unsplash.com/photo-1513258496099-48168024aec0') center/cover no-repeat;
        }

        #courses {
            background: url('https://images.unsplash.com/photo-1529070538774-1843cb3265df') center/cover no-repeat;
        }

        #teachers {
            background: url('https://images.unsplash.com/photo-1524178232363-1fb2b075b655') center/cover no-repeat;
        }

        #assignments {
            background: url('https://images.unsplash.com/photo-1519389950473-47ba0277781c') center/cover no-repeat;
        }

        #enrollments {
            background: url('https://images.unsplash.com/photo-1513258496099-48168024aec0') center/cover no-repeat;
        }

        footer {
            background: #0d6efd;
            color: #fff;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow">
    <div class="container">
        <a class="navbar-brand" href="#home">Enrollment System</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="students.php">Students</a></li>
                <li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li>
                <li class="nav-item"><a class="nav-link" href="teachers.php">Teachers</a></li>
                <li class="nav-item"><a class="nav-link" href="view_assignments.php">Assignments</a></li>
                <li class="nav-item"><a class="nav-link" href="view_enrollments.php">Enrollments</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section id="home" class="hero d-flex align-items-center">
    <div class="container text-center">
        <h1 class="display-4">Student Enrollment System</h1>
        <p class="lead mt-3">
            A complete solution for managing academic operations
        </p>
        <a href="#students" class="btn btn-outline-light btn-lg mt-3">
            Explore System
        </a>
    </div>
</section>

<!-- STUDENTS -->
<section id="students" class="section">
    <div class="overlay"></div>
    <div class="container section-content text-center">
        <h2><i class="bi bi-people-fill"></i> Students</h2>
        <p class="mt-3">Manage student records efficiently</p>
        <a href="students.php" class="btn btn-primary">Manage Students</a>
    </div>
</section>

<!-- COURSES -->
<section id="courses" class="section">
    <div class="overlay"></div>
    <div class="container section-content text-center">
        <h2><i class="bi bi-journal-bookmark-fill"></i> Courses</h2>
        <p class="mt-3">Create and organize courses</p>
        <a href="courses.php" class="btn btn-success">Manage Courses</a>
    </div>
</section>

<!-- TEACHERS -->
<section id="teachers" class="section">
    <div class="overlay"></div>
    <div class="container section-content text-center">
        <h2><i class="bi bi-person-badge-fill"></i> Teachers</h2>
        <p class="mt-3">Handle teacher information</p>
        <a href="teachers.php" class="btn btn-info">Manage Teachers</a>
    </div>
</section>

<!-- ASSIGNMENTS -->
<section id="assignments" class="section">
    <div class="overlay"></div>
    <div class="container section-content text-center">
        <h2><i class="bi bi-pencil-square"></i> Assignments</h2>
        <p class="mt-3">Assign teachers to courses</p>
        <a href="view_assignments.php" class="btn btn-warning">View Assignments</a>
    </div>
</section>

<!-- ENROLLMENTS -->
<section id="enrollments" class="section">
    <div class="overlay"></div>
    <div class="container section-content text-center">
        <h2><i class="bi bi-clipboard-check-fill"></i> Enrollments</h2>
        <p class="mt-3">Enroll students into courses</p>
        <a href="view_enrollments.php" class="btn btn-dark">View Enrollments</a>
    </div>
</section>

<!-- FOOTER -->
<footer class="text-center py-3">
    © 2025 Student Enrollment System
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
