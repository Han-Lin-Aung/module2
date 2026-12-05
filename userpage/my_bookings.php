<?php
session_start();
require_once "../connection.php";

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection failed.");
}

$searchEmail = trim($_GET["email"] ?? "");

if ($searchEmail !== "") {
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE email = ? ORDER BY id DESC");
    $stmt->bind_param("s", $searchEmail);
    $stmt->execute();
    $bookings = $stmt->get_result();
} else {
    $bookings = $conn->query("SELECT * FROM bookings ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUMÈ | My Bookings</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">

    <!-- Swiper.js -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            background-color: #faf7f8;
            color: #2d2227;
        }

        .booking-card {
            background: #ffffff;
            border: 1px solid #efe3e8;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 6px 20px rgba(80, 35, 55, 0.04);
            height: 100%;
        }

        .status-badge {
            font-size: 12px;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 20px;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-complete {
            background-color: #d1e7dd;
            color: #0f5132;
        }
    </style>
</head>

<body>
    <?php include("header.php") ?>
    <div class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h2 class="mb-1 fw-bold">My Bookings</h2>
                <p class="text-muted mb-0">Check your booking status (pending / complete).</p>
            </div>
            <a href="booking.php" class="btn btn-dark">+ New Booking</a>
        </div>

        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-5">
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email to filter..."
                    value="<?= htmlspecialchars($searchEmail, ENT_QUOTES, "UTF-8"); ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if ($searchEmail !== ""): ?>
                    <a href="my_bookings.php" class="btn btn-outline-secondary">Show All</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="row g-4">
            <?php if ($bookings && $bookings->num_rows > 0): ?>
                <?php while ($b = $bookings->fetch_assoc()): ?>
                    <?php
                    $st = strtolower(trim($b["status"] ?? "pending"));
                    $isComplete = ($st === "complete" || $st === "completed");
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="booking-card d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="mb-0 fw-bold">
                                        <?= htmlspecialchars($b["customer_name"], ENT_QUOTES, "UTF-8"); ?>
                                    </h5>
                                    <span class="status-badge <?= $isComplete ? "status-complete" : "status-pending"; ?>">
                                        <?= $isComplete ? "complete" : "pending"; ?>
                                    </span>
                                </div>

                                <p class="text-muted small mb-2">
                                    <?= htmlspecialchars($b["phone"], ENT_QUOTES, "UTF-8"); ?> ·
                                    <?= htmlspecialchars($b["email"], ENT_QUOTES, "UTF-8"); ?>
                                </p>

                                <p class="mb-2">
                                    <strong>Services:</strong><br>
                                    <?= htmlspecialchars($b["treatments"], ENT_QUOTES, "UTF-8"); ?>
                                </p>

                                <p class="small mb-2">
                                    <strong>Date:</strong> <?= htmlspecialchars($b["appointment_date"], ENT_QUOTES, "UTF-8"); ?><br>
                                    <strong>Time:</strong> <?= htmlspecialchars($b["appointment_time"], ENT_QUOTES, "UTF-8"); ?>
                                </p>
                            </div>

                            <div class="border-top pt-3 mt-2 d-flex justify-content-between align-items-center">
                                <span class="text-muted small">Total</span>
                                <strong class="text-danger">
                                    <?= number_format((float) $b["total_price"]); ?> MMK
                                </strong>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info mb-0">No bookings found.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <script src="../script.js"></script>
</body>

</html>