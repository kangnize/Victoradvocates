<?php
session_start();
include 'config.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Example: Fetch counts from database (replace with real queries)
$totalClients = $conn->query("SELECT COUNT(*) as total FROM clients")->fetch_assoc()['total'] ?? 0;
$activeCases = $conn->query("SELECT COUNT(*) as total FROM cases WHERE status='active'")->fetch_assoc()['total'] ?? 0;
$totalAppointments = $conn->query("SELECT COUNT(*) as total FROM appointments")->fetch_assoc()['total'] ?? 0;
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Victor Advocates</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3">
            <h4 class="text-center">Victor Advocates</h4>
            <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="clients.php"><i class="bi bi-people-fill me-2"></i> Clients</a>
            <a href="cases.php"><i class="bi bi-file-text-fill me-2"></i> Cases</a>
            <a href="appointments.php"><i class="bi bi-calendar-check-fill me-2"></i> Appointments</a>
            <a href="users.php"><i class="bi bi-person-lines-fill me-2"></i> Users</a>
            <a href="settings.php"><i class="bi bi-gear-fill me-2"></i> Settings</a>
            <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
        </div>

        <!-- Main Content -->
        <div class="main-content p-4 w-100">
            <div class="dashboard-header mb-4">
                <h2>Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?></h2>
                <small class="text-muted">Admin Dashboard</small>
            </div>

            <div class="row g-4">
                <!-- Dashboard Cards -->
                <div class="col-md-3">
                    <div class="card shadow-sm p-3 text-center rounded-4">
                        <i class="bi bi-people-fill fs-1 text-primary mb-2"></i>
                        <h5>Total Clients</h5>
                        <p class="fs-4 fw-bold"><?= $totalClients ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm p-3 text-center rounded-4">
                        <i class="bi bi-file-text-fill fs-1 text-warning mb-2"></i>
                        <h5>Active Cases</h5>
                        <p class="fs-4 fw-bold"><?= $activeCases ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm p-3 text-center rounded-4">
                        <i class="bi bi-calendar-check-fill fs-1 text-success mb-2"></i>
                        <h5>Appointments</h5>
                        <p class="fs-4 fw-bold"><?= $totalAppointments ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm p-3 text-center rounded-4">
                        <i class="bi bi-person-lines-fill fs-1 text-danger mb-2"></i>
                        <h5>Users</h5>
                        <p class="fs-4 fw-bold"><?= $totalUsers ?></p>
                    </div>
                </div>
            </div>

            <!-- Quick Links / Actions -->
            <div class="mt-5">
                <h4 class="mb-3">Quick Actions</h4>
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="clients.php" class="btn btn-primary w-100 rounded-pill"><i class="bi bi-people-fill me-2"></i> Manage Clients</a>
                    </div>
                    <div class="col-md-3">
                        <a href="cases.php" class="btn btn-warning w-100 rounded-pill text-white"><i class="bi bi-file-text-fill me-2"></i> Manage Cases</a>
                    </div>
                    <div class="col-md-3">
                        <a href="appointments.php" class="btn btn-success w-100 rounded-pill"><i class="bi bi-calendar-check-fill me-2"></i> Schedule Appointment</a>
                    </div>
                    <div class="col-md-3">
                        <a href="users.php" class="btn btn-danger w-100 rounded-pill"><i class="bi bi-person-lines-fill me-2"></i> Manage Users</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>