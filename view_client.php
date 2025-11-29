<?php
include 'config.php';

// Protect page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Validate client ID
if (!isset($_GET['id'])) {
    die("Client ID is missing.");
}

$client_id = intval($_GET['id']);

// Fetch client details
$client_query = $conn->prepare("SELECT * FROM clients WHERE id = ?");
$client_query->bind_param("i", $client_id);
$client_query->execute();
$client = $client_query->get_result()->fetch_assoc();

if (!$client) {
    die("Client not found.");
}

// Fetch case history
$cases_query = $conn->prepare("SELECT * FROM cases WHERE client_id = ? ORDER BY created_at DESC");
$cases_query->bind_param("i", $client_id);
$cases_query->execute();
$cases = $cases_query->get_result();

// Fetch appointments
$appointments_query = $conn->prepare("SELECT * FROM appointments WHERE client_id = ? ORDER BY appointment_date DESC");
$appointments_query->bind_param("i", $client_id);
$appointments_query->execute();
$appointments = $appointments_query->get_result();


// Fetch uploaded documents
$docs_query = $conn->prepare("SELECT * FROM documents WHERE client_id = ? ORDER BY uploaded_at DESC");
$docs_query->bind_param("i", $client_id);
$docs_query->execute();
$documents = $docs_query->get_result();

// Fetch notes
$notes_query = $conn->prepare("SELECT * FROM notes WHERE client_id = ? ORDER BY created_at DESC");
$notes_query->bind_param("i", $client_id);
$notes_query->execute();
$notes = $notes_query->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client History - <?= $client['name'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/clients.css">
</head>

<body>

    <div class="d-flex">

        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>

        <div class="main-content">

            <!-- Client Header -->
            <div class="card shadow-sm p-4 mb-4">
                <h3 class="fw-bold mb-1"><?= $client['name'] ?></h3>
                <p class="mb-0">📧 <?= $client['email'] ?></p>
                <p class="mb-0">📞 <?= $client['phone'] ?></p>
                <p class="text-muted mt-2">Joined: <?= date("d M Y", strtotime($client['created_at'])) ?></p>
            </div>

            <!-- Case History -->
            <div class="table-container mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold">Case History</h4>
                    <a href="add_case.php?client_id=<?= $client_id ?>" class="btn btn-primary btn-sm rounded-pill">+ Add Case</a>
                </div>

                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Case Title</th>
                            <th>Status</th>
                            <th>Filed On</th>
                            <th>Next Hearing</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($case = $cases->fetch_assoc()): ?>
                            <tr>
                                <td><?= $case['id'] ?></td>
                                <td><?= $case['title'] ?></td>
                                <td><span class="badge bg-info"><?= ucfirst($case['status']) ?></span></td>
                                <td><?= date("d M Y", strtotime($case['created_at'])) ?></td>
                                <td><?= $case['hearing_date'] ? date("d M Y", strtotime($case['hearing_date'])) : '--' ?></td>
                                <td>
                                    <a href="view_case.php?id=<?= $case['id'] ?>" class="btn btn-outline-primary btn-sm">View</a>
                                    <a href="edit_case.php?id=<?= $case['id'] ?>" class="btn btn-outline-warning btn-sm">Edit</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Appointment History -->
            <div class="table-container mb-4">
                <h4 class="fw-bold mb-3">Appointments</h4>

                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date & Time</th>
                            <th>Purpose</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($ap = $appointments->fetch_assoc()): ?>
                            <tr>
                                <td><?= $ap['id'] ?></td>
                                <td><?= date("d M Y - H:i", strtotime($ap['date'])) ?></td>
                                <td><?= $ap['purpose'] ?></td>
                                <td><span class="badge bg-secondary"><?= ucfirst($ap['status']) ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Uploaded Documents -->
            <div class="table-container mb-4">
                <h4 class="fw-bold mb-3">Uploaded Documents</h4>

                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Document Name</th>
                            <th>Uploaded On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($doc = $documents->fetch_assoc()): ?>
                            <tr>
                                <td><?= $doc['id'] ?></td>
                                <td><?= $doc['filename'] ?></td>
                                <td><?= date("d M Y", strtotime($doc['uploaded_at'])) ?></td>
                                <td><a href="uploads/<?= $doc['filename'] ?>" class="btn btn-outline-primary btn-sm" download>Download</a></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Notes -->
            <div class="table-container mb-4">
                <h4 class="fw-bold mb-3">Advocate Notes</h4>

                <?php while ($note = $notes->fetch_assoc()): ?>
                    <div class="card p-3 mb-2 shadow-sm">
                        <p><?= nl2br($note['note']) ?></p>
                        <small class="text-muted">
                            Added on: <?= date("d M Y - H:i", strtotime($note['created_at'])) ?>
                        </small>
                    </div>
                <?php endwhile; ?>
            </div>

        </div>
    </div>

</body>

</html>