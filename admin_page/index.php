<?php
require_once "../connection.php";

// 1. Summary Stats
$totalBookings = 0;
$pendingCount  = 0;
$completeCount = 0;
$totalRevenue  = 0;

$statsQuery = $conn->query("
    SELECT
        COUNT(*) AS total_bookings,
        SUM(CASE WHEN LOWER(TRIM(status)) = 'pending' THEN 1 ELSE 0 END) AS pending_count,
        SUM(CASE WHEN LOWER(TRIM(status)) IN ('complete', 'completed') THEN 1 ELSE 0 END) AS complete_count,
        COALESCE(SUM(CASE WHEN LOWER(TRIM(status)) IN ('complete', 'completed') THEN total_price ELSE 0 END), 0) AS total_revenue
    FROM bookings
");

if ($statsQuery && $statsRow = $statsQuery->fetch_assoc()) {
    $totalBookings = (int) ($statsRow["total_bookings"] ?? 0);
    $pendingCount  = (int) ($statsRow["pending_count"] ?? 0);
    $completeCount = (int) ($statsRow["complete_count"] ?? 0);
    $totalRevenue  = (float) ($statsRow["total_revenue"] ?? 0);
}

// 2. Today's Appointments
$todayBookings = $conn->query("
    SELECT * FROM bookings
    WHERE appointment_date = CURDATE()
    ORDER BY appointment_time ASC, id DESC
");

// 3. Recent Bookings (နောက်ဆုံး 5 ခု)
$recentBookings = $conn->query("
    SELECT * FROM bookings
    ORDER BY id DESC
    LIMIT 5
");
$counter = 1;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUMÈ Admin | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            background-color: #faf7f8;
            color: #2d2227;
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 28px;
        }

        .lume-card {
            background: #ffffff;
            border: 1px solid #efe3e8;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 6px 24px rgba(90, 32, 55, 0.04);
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid #efe3e8;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 6px 24px rgba(90, 32, 55, 0.04);
            height: 100%;
            transition: transform 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 1.25rem;
        }

        .icon-rose {
            background: #fdf0f5;
            color: #b86283;
        }

        .icon-amber {
            background: #fff4d6;
            color: #946200;
        }

        .icon-emerald {
            background: #d8f3e5;
            color: #146c43;
        }

        .icon-plum {
            background: #f5e6ed;
            color: #5a2037;
        }

        .status-badge {
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 999px;
            display: inline-block;
        }

        .badge-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .badge-complete {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .lume-btn-primary {
            background: linear-gradient(135deg, #cf829e 0%, #b86283 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .lume-btn-primary:hover {
            background: linear-gradient(135deg, #c27190 0%, #9e4c6c 100%);
            color: #ffffff;
        }

        .today-item {
            border: 1px solid #f2e6eb;
            background: #fffdfd;
            border-radius: 12px;
            padding: 12px 14px;
        }
    </style>
</head>

<body>
    <?php include("sidebar.php") ?>

    <main class="form_section main-content">
        <!-- Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h2 class="fw-bold mb-1" style="color: #2d2227;">Dashboard</h2>
                <p class="text-muted small mb-0">
                    Welcome back, <strong><?= htmlspecialchars($_SESSION["admin_username"] ?? "lumeadmin", ENT_QUOTES, "UTF-8"); ?></strong> · <?= date("D, d M Y"); ?>
                </p>
            </div>

            <a href="admin_bookings.php" class="lume-btn-primary">
                <i class="ri-calendar-check-line"></i>
                <span>Manage All Bookings</span>
            </a>
        </div>

        <!-- 1. Summary Stat Cards -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-semibold mb-1">Total Bookings</div>
                            <h3 class="fw-bold mb-0"><?= number_format($totalBookings); ?></h3>
                        </div>
                        <div class="stat-icon icon-rose">
                            <i class="ri-calendar-event-line"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-semibold mb-1">Pending</div>
                            <h3 class="fw-bold mb-0"><?= number_format($pendingCount); ?></h3>
                        </div>
                        <div class="stat-icon icon-amber">
                            <i class="ri-time-line"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-semibold mb-1">Completed</div>
                            <h3 class="fw-bold mb-0"><?= number_format($completeCount); ?></h3>
                        </div>
                        <div class="stat-icon icon-emerald">
                            <i class="ri-checkbox-circle-line"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small fw-semibold mb-1">Completed Revenue</div>
                            <h4 class="fw-bold mb-0" style="color: #9e4c6c;"><?= number_format($totalRevenue); ?> MMK</h4>
                        </div>
                        <div class="stat-icon icon-plum">
                            <i class="ri-wallet-3-line"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Recent Bookings & Today's Schedule -->
        <div class="row g-4">
            <!-- Recent Bookings Table -->
            <div class="col-lg-8">
                <div class="lume-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Recent Bookings</h5>
                        <a href="admin_bookings.php" class="small fw-semibold text-decoration-none" style="color: #9e4c6c;">
                            View All →
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Customer</th>
                                    <th>Treatments</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($recentBookings && $recentBookings->num_rows > 0):
                                ?>
                                    <?php while ($row = $recentBookings->fetch_assoc()):
                                    ?>
                                        <?php
                                        $st = strtolower(trim($row["status"] ?? "pending"));
                                        $isComplete = ($st === "complete" || $st === "completed");
                                        ?>
                                        <tr>
                                            <td><?php echo $counter ?> </td>
                                            <td>
                                                <div class="fw-semibold"><?= htmlspecialchars($row["customer_name"], ENT_QUOTES, "UTF-8"); ?></div>
                                                <small class="text-muted"><?= htmlspecialchars($row["appointment_date"], ENT_QUOTES, "UTF-8"); ?> · <?= htmlspecialchars($row["appointment_time"], ENT_QUOTES, "UTF-8"); ?></small>
                                            </td>
                                            <td><?= htmlspecialchars($row["treatments"], ENT_QUOTES, "UTF-8"); ?></td>
                                            <td class="fw-semibold"><?= number_format((float) $row["total_price"]); ?> MMK</td>
                                            <td>
                                                <span class="status-badge <?= $isComplete ? "badge-complete" : "badge-pending"; ?>">
                                                    <?= $isComplete ? "complete" : "pending"; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php
                                        $counter++;
                                    endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No bookings yet.</td>
                                    </tr>
                                <?php
                                endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Today's Appointments -->
            <div class="col-lg-4">
                <div class="lume-card">
                    <h5 class="fw-bold mb-3">Today's Appointments</h5>

                    <?php if ($todayBookings && $todayBookings->num_rows > 0): ?>
                        <div class="d-flex flex-column gap-2">
                            <?php while ($today = $todayBookings->fetch_assoc()): ?>
                                <?php
                                $tStatus = strtolower(trim($today["status"] ?? "pending"));
                                $tComplete = ($tStatus === "complete" || $tStatus === "completed");
                                ?>
                                <div class="today-item">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <strong class="small"><?= htmlspecialchars($today["appointment_time"], ENT_QUOTES, "UTF-8"); ?></strong>
                                        <span class="status-badge <?= $tComplete ? "badge-complete" : "badge-pending"; ?>">
                                            <?= $tComplete ? "complete" : "pending"; ?>
                                        </span>
                                    </div>
                                    <div class="fw-semibold small"><?= htmlspecialchars($today["customer_name"], ENT_QUOTES, "UTF-8"); ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($today["treatments"], ENT_QUOTES, "UTF-8"); ?></div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center text-muted py-4 small">
                            No appointments scheduled for today.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@14.0.1/swiper-bundle.min.js"></script>

    <script src="../script.js"></script>

</body>

</html>