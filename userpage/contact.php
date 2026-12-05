<?php
include "../connection.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["send_message"])) {

    $name = trim($_POST["customer_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (
        $name !== "" &&
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        $subject !== "" &&
        $message !== ""
    ) {

        $sql = "INSERT INTO contact_messages
                (customer_name, email, subject, message)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: contact.php?sent=1");
            exit;
        }

        if ($stmt) {

            $stmt->bind_param("ssss", $name, $email, $subject, $message);

            if ($stmt->execute()) {
                $success = "Thank you! Your message has been sent successfully.";
            } else {
                $error = "Database Error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            $error = "Prepare Error: " . $conn->error;
        }
    } else {
        $error = "Please fill in all fields with a valid email address.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LUME | Contact</title>

    <link rel="stylesheet" href="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">

    <!-- Swiper.js -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />

    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <?php include("header.php") ?>

    <section class="contact-section">

        <div class="contact-heading">
            <span class="heading-label">GET IN TOUCH</span>

            <h1>Contact Us</h1>

            <p>
                We'd love to hear from you. Fill out the form or reach us directly.
            </p>

            <div class="heading-decoration">
                <span></span>
                <span class="heart">♥</span>
                <span></span>
            </div>
        </div>


        <div class="contact-container">

            <div class="contact-info">

                <div class="contact-image">
                    <img src="../image/LUMÈ Beauty and Wellness Logo.png" alt="LUMÈ Beauty and Wellness">
                </div>

                <div class="info-list">

                    <div class="info-item">
                        <div class="info-icon">☎</div>

                        <div>
                            <h3>Phone</h3>
                            <p>+95 9 123 456 789</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">✉</div>

                        <div>
                            <h3>Email</h3>
                            <p>info@lume.com</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">⌖</div>

                        <div>
                            <h3>Our Address</h3>
                            <p>123 Beauty Street,<br>Yangon, Myanmar</p>
                        </div>
                    </div>

                </div>

                <div class="social-links">
                    <a href="#" aria-label="Facebook">f</a>
                    <a href="#" aria-label="Instagram">◎</a>
                    <a href="#" aria-label="YouTube">▶</a>
                    <a href="#" aria-label="TikTok">♪</a>
                </div>

            </div>


            <!-- Right Side: Contact Form -->
            <div class="contact-form-wrapper">

                <div class="form-heading">
                    <h2>Send Us a Message</h2>
                    <p>Your feedback and inquiries are important to us.</p>
                </div>

                <?php if ($success !== ""): ?>
                    <div class="success-message">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <?php if ($error !== ""): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>


                <form method="POST" action="">

                    <div class="form-grid">

                        <div class="form-group">
                            <input
                                type="text"
                                name="customer_name"
                                placeholder="Your Name *"
                                value="<?php echo htmlspecialchars($_POST['customer_name'] ?? ''); ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <input
                                type="email"
                                name="email"
                                placeholder="Your Email *"
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                required>
                        </div>

                        <div class="form-group full-width">
                            <select name="subject" required>
                                <option value="" disabled
                                    <?php echo empty($_POST['subject']) ? 'selected' : ''; ?>>
                                    Select a Subject *
                                </option>

                                <option value="General Inquiry">General Inquiry</option>
                                <option value="Service Information">Service Information</option>
                                <option value="Booking Inquiry">Booking Inquiry</option>
                                <option value="Feedback">Feedback</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="form-group full-width">
                            <textarea
                                name="message"
                                rows="6"
                                placeholder="Your Message *"
                                required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-group full-width">
                            <button type="submit" name="send_message">
                                <span>➤</span>
                                Send Message
                            </button>
                        </div>

                    </div>

                </form>

            </div>

        </div>

    </section>

    <?php include("footer.php") ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@14.0.1/swiper-bundle.min.js"></script>

    <script src="../script.js"></script>

</body>

</html>