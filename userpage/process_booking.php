<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../connection.php";

if (!isset($conn) || !($conn instanceof mysqli)) {
    die("Database connection failed.");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: booking.php");
    exit;
}

$userId         = (int) $_SESSION["user_id"];
$customerName   = trim($_POST["customer_name"] ?? "");
$phone          = trim($_POST["phone"] ?? "");
$email          = trim($_POST["email"] ?? "");
$appointmentDate = trim($_POST["appointment_date"] ?? "");
$appointmentTime = trim($_POST["appointment_time"] ?? "");
$specialRequest = trim($_POST["special_request"] ?? "");
$serviceIds     = $_POST["service_ids"] ?? [];

if (
    $customerName === "" ||
    $phone === "" ||
    $email === "" ||
    $appointmentDate === "" ||
    $appointmentTime === "" ||
    !is_array($serviceIds) ||
    count($serviceIds) === 0
) {
    die("Please select at least one treatment and fill all required fields.");
}

$cleanIds = array_values(array_unique(array_filter(array_map("intval", $serviceIds), fn($v) => $v > 0)));
if (count($cleanIds) === 0) {
    die("Invalid treatment selection.");
}

$placeholders = implode(",", array_fill(0, count($cleanIds), "?"));
$types = str_repeat("i", count($cleanIds));

$svcStmt = $conn->prepare("SELECT service_name, price FROM services WHERE id IN ($placeholders)");
if (!$svcStmt) {
    die("Service query prepare failed: " . $conn->error);
}

$svcStmt->bind_param($types, ...$cleanIds);
$svcStmt->execute();
$svcResult = $svcStmt->get_result();

$selectedNames = [];
$totalPrice = 0.0;

while ($row = $svcResult->fetch_assoc()) {
    $selectedNames[] = $row["service_name"];
    $totalPrice += (float) $row["price"];
}
$svcStmt->close();

if (count($selectedNames) === 0) {
    die("Selected services not found in database.");
}

$treatmentsText = implode(", ", $selectedNames);
$status = "pending";

$sql = "INSERT INTO bookings
        (customer_name, email, phone, treatments, total_price, appointment_date, appointment_time, special_request, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Insert prepare failed: " . $conn->error);
}

$stmt->bind_param(
    "ssssdssss",
    $customerName,
    $email,
    $phone,
    $treatmentsText,
    $totalPrice,
    $appointmentDate,
    $appointmentTime,
    $specialRequest,
    $status
);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: my_bookings.php?booked=1");
    exit;
} else {
    die("Insert execute failed: " . $stmt->error);
}
