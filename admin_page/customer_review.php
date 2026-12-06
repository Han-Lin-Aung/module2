<?php

require_once "../connection.php";

$tableName = "customers_reviews";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    $deleteId = (int) $_POST["delete_id"];
    if ($deleteId > 0) {
        $stmt = $conn->prepare("DELETE FROM `$tableName` WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $deleteId);
            if ($stmt->execute()) {
                $stmt->close();
                header("Location: customer_review.php?deleted=1");
                exit;
            } else {
                die("Delete failed: " . $stmt->error);
            }
        } else {
            die("Prepare failed: " . $conn->error);
        }
    }
}

// Fetch all reviews
$result = $conn->query("SELECT id, customer_name, rating, review, created_date FROM `$tableName` ORDER BY id DESC");
$totalReviews = $result ? $result->num_rows : 0;

// Average rating
$avgRating = 0;
$avgQuery = $conn->query("SELECT COALESCE(AVG(rating), 0) AS avg_rating FROM `$tableName`");
if ($avgQuery && $avgRow = $avgQuery->fetch_assoc()) {
    $avgRating = round((float) ($avgRow["avg_rating"] ?? 0), 1);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUMÈ Admin | Customer Reviews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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

        .stat-pill {
            background: #fdf0f5;
            color: #9e4c6c;
            border: 1px solid #eed6e0;
            font-size: 0.84rem;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 999px;
        }

        .review-card {
            background: #ffffff;
            border: 1px solid #efe3e8;
            border-radius: 16px;
            padding: 18px 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .review-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(90, 32, 55, 0.07);
        }

        .reviewer-avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #cf829e 0%, #9e4c6c 100%);
            color: #ffffff;
            font-weight: 700;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .star-group {
            color: #e59819;
            font-size: 0.95rem;
        }

        .comment-box {
            background: #fdf9fb;
            border: 1px solid #f2e4ea;
            border-radius: 12px;
            padding: 12px 14px;
            color: #3d2e35;
            font-size: 0.94rem;
            line-height: 1.55;
        }

        .btn-lume-delete {
            background: #fff1f3;
            color: #b4233c;
            border: 1px solid #f8d0d7;
            border-radius: 10px;
            padding: 6px 12px;
            font-size: 0.83rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-lume-delete:hover {
            background: #dc3545;
            color: #ffffff;
            border-color: #dc3545;
        }
    </style>
</head>

<body>
    <?php include("sidebar.php"); ?>
    <div class="form_section admin-layout">


        <main class="main-content">
            <!-- Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <div>
                    <h2 class="fw-bold mb-1" style="color: #2d2227;">Customer Reviews</h2>
                    <p class="text-muted small mb-0">Manage ratings and reviews submitted by salon customers.</p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <span class="stat-pill">
                        <i class="ri-star-fill text-warning me-1"></i>
                        Avg: <?= number_format($avgRating, 1); ?> / 5.0
                    </span>
                    <span class="stat-pill">
                        <i class="ri-chat-quote-line me-1"></i>
                        Total Reviews: <?= (int) $totalReviews; ?>
                    </span>
                </div>
            </div>

            <?php if (isset($_GET["deleted"]) && $_GET["deleted"] === "1"): ?>
                <div class="alert alert-success d-flex align-items-center py-2 px-3 small rounded-3 mb-3" role="alert" style="display: flex !important;">
                    <i class="ri-checkbox-circle-line me-2 fs-5"></i>
                    <span>Review deleted successfully.</span>
                </div>
            <?php endif; ?>

            <!-- Reviews List -->
            <?php if ($result && $result->num_rows > 0): ?>
                <div class="row g-3">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <?php
                        $reviewerName = $row["customer_name"] ?? "Customer";
                        $initial = strtoupper(mb_substr(trim($reviewerName), 0, 1));
                        $rating = max(1, min(5, (int) ($row["rating"] ?? 5)));
                        ?>
                        <div class="col-md-6">
                            <div class="review-card h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="reviewer-avatar">
                                                <?= htmlspecialchars($initial, ENT_QUOTES, "UTF-8"); ?>
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-0"><?= htmlspecialchars($reviewerName, ENT_QUOTES, "UTF-8"); ?></h6>
                                                <div class="star-group">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="<?= $i <= $rating ? 'ri-star-fill' : 'ri-star-line'; ?>"></i>
                                                    <?php endfor; ?>
                                                    <span class="text-muted small ms-1">(<?= $rating; ?>/5)</span>
                                                </div>
                                            </div>
                                        </div>

                                        <form method="POST" action="" onsubmit="return confirm('Delete this review?');">
                                            <input type="hidden" name="delete_id" value="<?= (int) $row["id"]; ?>">
                                            <button type="submit" class="btn-lume-delete">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </form>
                                    </div>

                                    <div class="comment-box mb-3">
                                        <?= nl2br(htmlspecialchars($row["review"] ?? "", ENT_QUOTES, "UTF-8")); ?>
                                    </div>
                                </div>

                                <div class="text-end text-muted small">
                                    <i class="ri-time-line me-1"></i>
                                    <?= !empty($row["created_date"]) ? date("d M Y, h:i A", strtotime($row["created_date"])) : ""; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="lume-card text-center py-5">
                    <i class="ri-star-smile-line fs-1 d-block mb-2" style="color: #cf829e;"></i>
                    <h6 class="fw-bold mb-1">No Customer Reviews Yet</h6>
                    <p class="text-muted small mb-0">Reviews submitted by customers will appear here.</p>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <script src="../script.js"></script>

</body>

</html>