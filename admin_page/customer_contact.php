<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../connection.php";

// Delete Feedback Message
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    $deleteId = (int) $_POST["delete_id"];

    if ($deleteId > 0) {
        $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $deleteId);
            if ($stmt->execute()) {
                $stmt->close();
                header("Location: customer_contact.php?deleted=");
                exit;
            } else {
                die("Delete failed: " . $stmt->error);
            }
        } else {
            die("Prepare failed: " . $conn->error);
        }
    }
}

// Fetch all feedback/contact messages
$result = $conn->query("SELECT * FROM contact_messages ORDER BY id DESC");
$totalMessages = $result ? $result->num_rows : 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUMÈ Admin | Customer Feedback & Contact</title>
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

        .count-pill {
            background: #fdf0f5;
            color: #9e4c6c;
            border: 1px solid #eed6e0;
            font-size: 0.84rem;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 999px;
        }

        .feedback-card {
            background: #ffffff;
            border: 1px solid #efe3e8;
            border-radius: 16px;
            padding: 18px 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .feedback-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(90, 32, 55, 0.07);
        }

        .sender-avatar {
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

        .message-box {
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
                    <h2 class="fw-bold mb-1" style="color: #2d2227;">Customer Feedback &amp; Contact</h2>
                    <p class="text-muted small mb-0">View inquiries and reviews submitted by salon customers.</p>
                </div>

                <span class="count-pill">
                    <i class="ri-mail-unread-line me-1"></i>
                    Total Messages: <?= (int) $totalMessages; ?>
                </span>
            </div>

            <?php if (isset($_GET["deleted"]) && $_GET["deleted"] === "1"): ?>
                <div class="alert alert-success d-flex align-items-center py-2 px-3 small rounded-3 mb-3" role="alert" style="display: flex !important;">
                    <i class="ri-checkbox-circle-line me-2 fs-5"></i>
                    <span>Message deleted successfully.</span>
                </div>
            <?php endif; ?>

            <!-- Feedback Cards List -->
            <?php if ($result && $result->num_rows > 0): ?>
                <div class="row g-3">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <?php
                        $senderName = $row["customer_name"] ?? "Customer";
                        $initial = strtoupper(mb_substr(trim($senderName), 0, 1));
                        ?>
                        <div class="col-md-6">
                            <div class="feedback-card h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="sender-avatar">
                                                <?= htmlspecialchars($initial, ENT_QUOTES, "UTF-8"); ?>
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-0"><?= htmlspecialchars($senderName, ENT_QUOTES, "UTF-8"); ?></h6>
                                                <div class="small text-muted">
                                                    <i class="ri-mail-line me-1"></i><?= htmlspecialchars($row["email"] ?? "", ENT_QUOTES, "UTF-8"); ?>
                                                    <?php if (!empty($row["phone"])): ?>
                                                        · <i class="ri-phone-line me-1"></i><?= htmlspecialchars($row["phone"], ENT_QUOTES, "UTF-8"); ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <form method="POST" action="" onsubmit="return confirm('Delete this message?');">
                                            <input type="hidden" name="delete_id" value="<?= (int) $row["id"]; ?>">
                                            <button type="submit" class="btn-lume-delete">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </form>
                                    </div>

                                    <?php if (!empty($row["subject"])): ?>
                                        <div class="small fw-semibold mb-2" style="color: #8f3f60;">
                                            Subject: <?= htmlspecialchars($row["subject"], ENT_QUOTES, "UTF-8"); ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="message-box mb-3">
                                        <?= nl2br(htmlspecialchars($row["message"] ?? "", ENT_QUOTES, "UTF-8")); ?>
                                    </div>
                                </div>

                                <div class="text-end text-muted small">
                                    <i class="ri-time-line me-1"></i>
                                    <?= !empty($row["created_at"]) ? date("d M Y, h:i A", strtotime($row["created_at"])) : ""; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="lume-card text-center py-5">
                    <i class="ri-chat-smile-2-line fs-1 d-block mb-2" style="color: #cf829e;"></i>
                    <h6 class="fw-bold mb-1">No Feedback or Messages Yet</h6>
                    <p class="text-muted small mb-0">Customer contact submissions will appear here automatically.</p>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@14.0.1/swiper-bundle.min.js"></script>
    <script src="../script.js"></script>

</body>

</html>