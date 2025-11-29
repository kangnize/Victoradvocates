<?php
session_start();
include 'config.php';

// Ensure only admin/staff can access
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Validate ID
if (!isset($_GET['id'])) {
    die("Client ID missing!");
}

$client_id = intval($_GET['id']);

// Fetch client data
$stmt = $conn->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->bind_param("i", $client_id);
$stmt->execute();
$result = $stmt->get_result();
$client = $result->fetch_assoc();

if (!$client) {
    die("Client not found!");
}

// Update client if form submitted
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $update = $conn->prepare("UPDATE clients SET name=?, email=?, phone=? WHERE id=?");
    $update->bind_param("sssi", $name, $email, $phone, $client_id);

    if ($update->execute()) {
        header("Location: clients.php?updated=1");
        exit;
    } else {
        $error = "Failed to update client!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Client - Victor Advocates</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/clients.css">
</head>

<body>

    <div class="d-flex">

        <!-- Sidebar -->
        <div class="sidebar">
            <h4>Victor Advocates</h4>
            <a href="dashboard.php">Dashboard</a>
            <a href="clients.php">Clients</a>
            <a href="cases.php">Cases</a>
            <a href="appointments.php">Appointments</a>
            <a href="users.php">Users</a>
            <a href="settings.php">Settings</a>
            <a href="logout.php">Logout</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">

            <h2 class="page-title">Edit Client</h2>

            <div class="table-container mt-3 p-4">

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Client Name</label>
                        <input type="text" name="name" class="form-control" value="<?= $client['name'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?= $client['email'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?= $client['phone'] ?>" required>
                    </div>

                    <button type="submit" name="update" class="btn btn-primary rounded-pill px-4">Update Client</button>
                    <a href="clients.php" class="btn btn-secondary rounded-pill px-4 ms-2">Cancel</a>

                </form>

            </div>
        </div>
    </div>

</body>

</html>