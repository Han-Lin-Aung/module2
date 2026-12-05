<?php
session_start();
require_once "../connection.php";

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection failed.");
}

$currentPage = isset($_GET["page"]) ? (int) $_GET["page"] : 1;
if ($currentPage < 1) {
    $currentPage = 1;
}

if (isset($_GET["complete_id"])) {
    $bookingId = (int) $_GET["complete_id"];

    if ($bookingId > 0) {
        $stmt = $conn->prepare("UPDATE bookings SET status = 'complete' WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $bookingId);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $_SESSION["admin_msg"] = "Booking #$bookingId changed to complete!";
            } else {
                $_SESSION["admin_msg"] = "Not updated (ID #$bookingId not found or already complete).";
            }
            $stmt->close();
        }
    }

    $redirectUrl = basename($_SERVER["PHP_SELF"]) . ($currentPage > 1 ? "?page=" . $currentPage : "");
    header("Location: " . $redirectUrl);
    exit;
}

if (isset($_GET["delete_id"])) {
    $deleteId = (int) $_GET["delete_id"];

    if ($deleteId > 0) {
        $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ? AND status IN ('complete', 'completed')");
        if ($stmt) {
            $stmt->bind_param("i", $deleteId);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $_SESSION["admin_msg"] = "Booking #$deleteId deleted!";
            } else {
                $_SESSION["admin_msg"] = "Could not delete Booking #$deleteId (only complete bookings can be deleted).";
            }
            $stmt->close();
        }
    }

    $redirectUrl = basename($_SERVER["PHP_SELF"]) . ($currentPage > 1 ? "?page=" . $currentPage : "");
    header("Location: " . $redirectUrl);
    exit;
}

$msg = $_SESSION["admin_msg"] ?? "";
unset($_SESSION["admin_msg"]);

$totalRecords = 0;
$countResult = $conn->query("SELECT COUNT(*) AS total FROM bookings");
if ($countResult && $countRow = $countResult->fetch_assoc()) {
    $totalRecords = (int) $countRow["total"];
}

$perPage = 10;
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

if ($currentPage > $totalPages) {
    $currentPage = $totalPages;
}

$offset = ($currentPage - 1) * $perPage;

$stmt = $conn->prepare("SELECT * FROM bookings ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $perPage, $offset);
$stmt->execute();
$bookings = $stmt->get_result();

$startItem = $totalRecords > 0 ? $offset + 1 : 0;
$endItem = min($offset + $perPage, $totalRecords);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUMÈ Admin | Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .table-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
        }

        .btn-action {
            position: relative;
            z-index: 10;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <?php include("sidebar.php") ?>

    <div class="form_section container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h2 class="mb-0 fw-bold">Admin - Booking Management</h2>
                <small class="text-muted">
                    Showing <?= $startItem; ?>–<?= $endItem; ?> of <?= $totalRecords; ?> bookings (10 per page)
                </small>
            </div>
            <a href="../userpage/my_bookings.php" class="btn btn-outline-dark btn-sm">View Customer Page</a>
        </div>

        <?php if ($msg !== ""): ?>
            <div class="alert alert-success"><?= htmlspecialchars($msg, ENT_QUOTES, "UTF-8"); ?></div>
        <?php endif; ?>

        <div class="table-responsive table-card">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Customer</th>
                        <th>Treatments</th>
                        <th>Date &amp; Time</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($bookings && $bookings->num_rows > 0): ?>
                        <?php while ($row = $bookings->fetch_assoc()): ?>
                            <?php
                            $status = strtolower(trim($row["status"] ?? "pending"));
                            $isComplete = ($status === "complete" || $status === "completed");
                            $pageQuery = $currentPage > 1 ? "&page=" . $currentPage : "";
                            ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($row["customer_name"], ENT_QUOTES, "UTF-8"); ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($row["phone"], ENT_QUOTES, "UTF-8"); ?></small>
                                </td>
                                <td><?= htmlspecialchars($row["treatments"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td>
                                    <?= htmlspecialchars($row["appointment_date"], ENT_QUOTES, "UTF-8"); ?><br>
                                    <small><?= htmlspecialchars($row["appointment_time"], ENT_QUOTES, "UTF-8"); ?></small>
                                </td>
                                <td><?= number_format((float) $row["total_price"]); ?> MMK</td>
                                <td>
                                    <?php if ($isComplete): ?>
                                        <span class="badge bg-success px-3 py-2">complete</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark px-3 py-2">pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!$isComplete): ?>
                                        <a
                                            href="?complete_id=<?= (int) $row["id"]; ?><?= $pageQuery; ?>"
                                            class="btn btn-success btn-sm btn-action">
                                            Complete
                                        </a>
                                    <?php else: ?>
                                        <a
                                            href="?delete_id=<?= (int) $row["id"]; ?><?= $pageQuery; ?>"
                                            class="btn btn-danger btn-sm btn-action"
                                            onclick="return confirm('Delete Booking #<?= (int) $row["id"]; ?>?');">
                                            Delete
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No bookings found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- Pagination Controls -->
            <?php if ($totalPages > 1): ?>
                <nav aria-label="Booking pagination" class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="text-muted small">
                        Page <?= $currentPage; ?> of <?= $totalPages; ?>
                    </span>

                    <ul class="pagination mb-0">
                        <li class="page-item <?= ($currentPage <= 1) ? "disabled" : ""; ?>">
                            <a class="page-link" href="?page=<?= max(1, $currentPage - 1); ?>">Previous</a>
                        </li>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= ($i === $currentPage) ? "active" : ""; ?>">
                                <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <li class="page-item <?= ($currentPage >= $totalPages) ? "disabled" : ""; ?>">
                            <a class="page-link" href="?page=<?= min($totalPages, $currentPage + 1); ?>">Next</a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <script src="../script.js"></script>

</body>

</html>
<?php $stmt->close(); ?>