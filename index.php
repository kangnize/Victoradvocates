<?php
session_start();
include 'config.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query admins table
    $stmt = $conn->prepare("SELECT * FROM admins WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if ($admin) {
        // If you stored password with MD5 (temporary/testing)
        if (md5($password) === $admin['password']) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password!";
        }
    } else {
        $error = "Invalid email or password!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Victor Advocates</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/index.css" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Victor Advocates</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                    <li class="nav-item">
                        <button class="btn btn-outline-primary ms-2" data-bs-toggle="modal" data-bs-target="#loginModal">Login</button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero text-center text-white" style="background: linear-gradient(135deg, #0d6efd, #4da6ff); padding: 120px 0;">
        <div class="container py-5">
            <h1 class="display-4 fw-bold">Simplifying Client Case Management</h1>
            <p class="lead mt-3">Streamline your law practice with our comprehensive case management system. Manage clients, track cases, and schedule appointments all in one place.</p>
            <a href="register.php" class="btn btn-light btn-lg mt-3 rounded-pill px-4">Get Started</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Powerful Features for Modern Law Firms</h2>
            <p class="mb-5">Everything you need to manage your practice efficiently and professionally</p>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow-sm p-4 h-100 rounded-4">
                        <i class="bi bi-people-fill mb-3 feature-icon"></i>
                        <h5 class="fw-bold">Client Management</h5>
                        <p>Efficiently organize and manage all your client information in one secure, centralized location.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm p-4 h-100 rounded-4">
                        <i class="bi bi-file-text-fill mb-3 feature-icon"></i>
                        <h5 class="fw-bold">Case Management</h5>
                        <p>Track case progress, deadlines, and important milestones with all case-related documents accessible instantly.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm p-4 h-100 rounded-4">
                        <i class="bi bi-calendar-check-fill mb-3 feature-icon"></i>
                        <h5 class="fw-bold">Appointments & Scheduling</h5>
                        <p>Seamlessly schedule consultations, court dates, and meetings. Automated reminders ensure you never miss an important appointment.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">About Victor Advocates</h2>
            <p>Victor Advocates is a cutting-edge case management system designed specifically for modern law firms.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Get in Touch</h2>
            <p>Email: <a href="mailto:contact@victoradvocates.com">contact@victoradvocates.com</a></p>
            <p>Phone: +1 (555) 123-4567</p>
            <p>Location: 123 Legal Street, Law City, LC 12345</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-3 bg-dark text-white text-center">
        &copy; 2025 Victor Advocates. All rights reserved.
    </footer>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 shadow-lg">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="loginModalLabel">Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control rounded-pill" placeholder="Email" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control rounded-pill" placeholder="Password" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100 rounded-pill">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>