<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../connection.php";

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection failed.");
}

// Fetch services from database
$services = $conn->query("SELECT * FROM services ORDER BY id ASC");

// Logged-in customer info (if available)
$customerName  = $_SESSION["user_name"] ?? "";
$customerEmail = $_SESSION["user_email"] ?? "";
$customerPhone = $_SESSION["user_phone"] ?? "";

$timeSlots = [
    "09:00 AM",
    "10:30 AM",
    "12:00 PM",
    "02:00 PM",
    "03:30 PM",
    "05:00 PM",
    "06:30 PM"
];
?>

<?php
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUMÈ | Book Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            background-color: #faf7f8;
            color: #2d2227;
            padding-bottom: 50px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .booking-card,
        .summary-card {
            background: #ffffff;
            border: 1px solid #efe3e8;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 6px 24px rgba(80, 35, 55, 0.04);
        }

        .summary-card {
            position: sticky;
            top: 24px;
        }

        .service-item {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;
            height: 100%;
            padding: 16px 46px 16px 16px;
            border: 1.5px solid #eadce2;
            border-radius: 12px;
            background: #fffdfd;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .service-item:hover {
            border-color: #cf829e;
        }

        .service-item input[type="checkbox"] {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 3;
            margin: 0;
        }

        .service-thumb,
        .service-content,
        .check-icon {
            position: relative;
            z-index: 2;
            pointer-events: none;
        }

        .service-thumb {
            width: 64px;
            height: 64px;
            border-radius: 10px;
            object-fit: cover;
            flex-shrink: 0;
            border: 1px solid #efe3e8;
            background-color: #fdf5f8;
        }

        .service-content {
            flex: 1;
            min-width: 0;
        }

        .check-icon {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 1.5px solid #e2cdd5;
            display: grid;
            place-items: center;
            color: transparent;
            font-size: 13px;
        }

        .service-item.selected {
            border-color: #cf829e;
            background-color: #fff4f7;
        }

        .service-item.selected .check-icon {
            background-color: #cf829e;
            border-color: #cf829e;
            color: #ffffff;
        }

        .service-price {
            color: #b86283;
            font-weight: 700;
            margin-top: 8px;
        }

        .time-slots {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .slot-btn {
            position: relative;
            z-index: 2;
            border: 1.5px solid #e5d6dc;
            background: #ffffff;
            color: #5c4b53;
            border-radius: 9px;
            padding: 9px 14px;
            font-size: 13px;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .slot-btn:hover,
        .slot-btn.active {
            background: #cf829e;
            border-color: #cf829e;
            color: #ffffff;
        }

        .total-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff3f6;
            border-radius: 12px;
            padding: 14px 16px;
            margin: 18px 0;
        }

        .total-box h4 {
            margin: 0;
            color: #b86283;
            font-weight: 700;
        }

        .submit-btn {
            width: 100%;
            border: none;
            border-radius: 10px;
            padding: 13px;
            background: #cf829e;
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .submit-btn:hover {
            background: #b86283;
        }

        .lume-user-bookings-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 999px;
            background-color: #fdf2f6;
            color: #5a2037;
            border: 1px solid #e7c2d0;
            font-weight: 600;
            font-size: 0.92rem;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(90, 32, 55, 0.06);
            transition: all 0.2s ease;
        }

        .lume-user-bookings-link:hover {
            background-color: #5a2037;
            color: #ffffff;
            border-color: #5a2037;
            transform: translateY(-1px);
        }

        .form-control:focus {
            border-color: #cf829e;
            box-shadow: 0 0 0 0.2rem rgba(207, 130, 158, 0.2);
        }
    </style>
</head>

<body>

    <?php include("header.php") ?>

    <div class="container py-4">
        <!-- Top Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h2 class="fw-bold mb-1" style="color: #5a2037;">LUMÈ Salon Booking</h2>
                <p class="text-muted small mb-0">Select your preferred treatments, date, and time slot.</p>
            </div>

            <a href="my_bookings.php" class="lume-user-bookings-link">
                <i class="ri-calendar-check-line"></i>
                <span>My Bookings</span>
            </a>
        </div>

        <form method="POST" action="process_booking.php" id="bookingForm">
            <div class="row g-4">
                <!-- Left Column: Services, Date & Time, Customer Details -->
                <div class="col-lg-8">
                    <!-- 1. Select Services -->
                    <div class="booking-card">
                        <h5 class="fw-bold mb-3">1. Choose Treatments</h5>
                        <div class="row g-3">
                            <?php if ($services && $services->num_rows > 0): ?>
                                <?php while ($service = $services->fetch_assoc()): ?>
                                    <?php
                                    $id        = (int) $service["id"];
                                    $name      = htmlspecialchars($service["service_name"], ENT_QUOTES, "UTF-8");
                                    $desc      = htmlspecialchars($service["description"] ?? "", ENT_QUOTES, "UTF-8");
                                    $price     = (float) $service["price"];
                                    $imageFile = trim($service["image"] ?? "");
                                    $imageUrl  = "../photos/" . htmlspecialchars($imageFile !== "" ? $imageFile : "default.jpg", ENT_QUOTES, "UTF-8");
                                    ?>
                                    <div class="col-md-6">
                                        <label class="service-item">
                                            <input
                                                type="checkbox"
                                                name="service_ids[]"
                                                value="<?= $id; ?>"
                                                data-name="<?= $name; ?>"
                                                data-price="<?= $price; ?>">
                                            <span class="check-icon"><i class="bi bi-check-lg"></i></span>

                                            <img
                                                src="<?= $imageUrl; ?>"
                                                alt="<?= $name; ?>"
                                                class="service-thumb"
                                                onerror="this.style.display='none';">

                                            <div class="service-content">
                                                <h6 class="mb-1 fw-bold"><?= $name; ?></h6>
                                                <p class="text-muted small mb-0"><?= $desc; ?></p>
                                                <div class="service-price"><?= number_format($price); ?> MMK</div>
                                            </div>
                                        </label>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="col-12">
                                    <p class="text-muted mb-0">No services available at the moment.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- 2. Date & Time -->
                    <div class="booking-card">
                        <h5 class="fw-bold mb-3">2. Preferred Date &amp; Time</h5>

                        <div class="mb-3">
                            <label for="appointment_date" class="form-label fw-semibold small">Appointment Date</label>
                            <input
                                type="date"
                                name="appointment_date"
                                id="appointment_date"
                                class="form-control"
                                min="<?= date('Y-m-d'); ?>"
                                required>
                        </div>

                        <div>
                            <label class="form-label fw-semibold small d-block mb-2">Time Slot</label>
                            <input type="hidden" name="appointment_time" id="appointment_time" required>
                            <div class="time-slots">
                                <?php foreach ($timeSlots as $slot): ?>
                                    <button type="button" class="slot-btn" data-slot="<?= htmlspecialchars($slot, ENT_QUOTES, 'UTF-8'); ?>">
                                        <?= htmlspecialchars($slot, ENT_QUOTES, "UTF-8"); ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Customer Information -->
                    <div class="booking-card">
                        <h5 class="fw-bold mb-3">3. Your Details</h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="customer_name" class="form-label fw-semibold small">Full Name</label>
                                <input
                                    type="text"
                                    name="customer_name"
                                    id="customer_name"
                                    class="form-control"
                                    placeholder="Enter your name"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold small">Phone Number</label>
                                <input
                                    type="text"
                                    name="phone"
                                    id="phone"
                                    class="form-control"
                                    placeholder="09xxxxxxxxx"
                                    value="<?= htmlspecialchars($customerPhone, ENT_QUOTES, 'UTF-8'); ?>"
                                    required>
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label fw-semibold small">Email Address</label>
                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="form-control"
                                    placeholder="you@example.com"
                                    required>
                            </div>

                            <div class="col-12">
                                <label for="special_request" class="form-label fw-semibold small">Special Request (Optional)</label>
                                <textarea
                                    name="special_request"
                                    id="special_request"
                                    rows="3"
                                    class="form-control"
                                    placeholder="Any skin sensitivity, notes, or preferences..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Booking Summary -->
                <div class="col-lg-4">
                    <div class="summary-card">
                        <h5 class="fw-bold mb-3">Booking Summary</h5>

                        <div class="mb-2 small text-muted">Selected Treatments:</div>
                        <div id="selectedServicesList" class="mb-3 small fw-semibold" style="color: #5a2037;">
                            None selected
                        </div>

                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Date:</span>
                            <span id="summaryDate" class="fw-semibold">—</span>
                        </div>

                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted">Time:</span>
                            <span id="summaryTime" class="fw-semibold">—</span>
                        </div>

                        <div class="total-box">
                            <span class="fw-bold small">Total</span>
                            <h4 id="totalPriceText">0 MMK</h4>
                        </div>

                        <button type="submit" class="submit-btn" id="submitBookingBtn">
                            Confirm Booking
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@14.0.1/swiper-bundle.min.js"></script>

    <script>
        const checkboxes = document.querySelectorAll('.service-item input[type="checkbox"]');
        const selectedServicesList = document.getElementById("selectedServicesList");
        const totalPriceText = document.getElementById("totalPriceText");

        const dateInput = document.getElementById("appointment_date");
        const summaryDate = document.getElementById("summaryDate");

        const slotButtons = document.querySelectorAll(".slot-btn");
        const timeInput = document.getElementById("appointment_time");
        const summaryTime = document.getElementById("summaryTime");

        const bookingForm = document.getElementById("bookingForm");
        const submitBookingBtn = document.getElementById("submitBookingBtn");

        function updateSummary() {
            const selectedNames = [];
            let total = 0;

            checkboxes.forEach((cb) => {
                const card = cb.closest(".service-item");
                if (cb.checked) {
                    card?.classList.add("selected");
                    selectedNames.push(cb.dataset.name);
                    total += parseFloat(cb.dataset.price || 0);
                } else {
                    card?.classList.remove("selected");
                }
            });

            selectedServicesList.textContent = selectedNames.length > 0 ?
                selectedNames.join(", ") :
                "None selected";

            totalPriceText.textContent = total.toLocaleString() + " MMK";
        }

        checkboxes.forEach((cb) => {
            cb.addEventListener("change", updateSummary);
        });

        dateInput.addEventListener("change", () => {
            summaryDate.textContent = dateInput.value || "—";
        });

        slotButtons.forEach((btn) => {
            btn.addEventListener("click", () => {
                slotButtons.forEach((b) => b.classList.remove("active"));
                btn.classList.add("active");
                const chosenSlot = btn.dataset.slot || "";
                timeInput.value = chosenSlot;
                summaryTime.textContent = chosenSlot || "—";
            });
        });

        bookingForm.addEventListener("submit", (e) => {
            const checkedCount = Array.from(checkboxes).filter((c) => c.checked).length;
            if (checkedCount === 0) {
                e.preventDefault();
                alert("Please select at least one treatment.");
                return;
            }
            if (!timeInput.value) {
                e.preventDefault();
                alert("Please select a time slot.");
                return;
            }
            submitBookingBtn.disabled = true;
        });
    </script>

</body>

</html>