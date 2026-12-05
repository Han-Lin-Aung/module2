<?php

include "../connection.php";

$message = "";

if (isset($_POST['submit_review'])) {

    $name = trim($_POST['customer_name'] ?? '');
    $rating = (int) ($_POST['rating'] ?? 0);
    $review = trim($_POST['review'] ?? '');

    if (
        $name !== "" &&
        $rating >= 1 &&
        $rating <= 5 &&
        $review !== ""
    ) {

        $sql = "INSERT INTO customers_reviews
                (customer_name, rating, review)
                VALUES (?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if ($stmt) {

            $stmt->bind_param("sis", $name, $rating, $review);

            if ($stmt->execute()) {
                $message = "Thank you! Your review has been submitted.";
            } else {
                $message = "Database Error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            $message = "Prepare Error: " . $conn->error;
        }
    } else {
        $message = "Please fill in all fields correctly.";
    }
}


$sql = "SELECT * FROM customers_reviews ORDER BY created_date DESC";

$reviews = $conn->query($sql);

if (!$reviews) {
    die("Fetch Error: " . $conn->error);
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUME | Review_Form</title>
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

    <section class="lume-review-section">
        <div class="container">

            <div class="review-heading text-center">
                <span>YOUR EXPERIENCE MATTERS</span>
                <h2>We'd Love To Hear From You</h2>
                <p>
                    Your feedback helps us create a better beauty experience.
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8">

                    <div class="review-card">

                        <div class="review-card-heading">
                            <h3>Share Your Experience</h3>
                            <p>Tell us how we made you feel.</p>
                        </div>

                        <?php if (!empty($message)): ?>
                            <div class="alert alert-info">
                                <?php echo htmlspecialchars($message); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST">

                            <div class="row g-4">

                                <div class="col-md-6">
                                    <label for="customer_name">
                                        Full Name
                                    </label>

                                    <input
                                        type="text"
                                        name="customer_name"
                                        id="customer_name"
                                        placeholder="Your full name"
                                        required>
                                </div>

                                <div class="col-12">
                                    <label class="rating-title">
                                        How would you rate our service?
                                    </label>

                                    <div class="rating-stars">

                                        <input type="radio" name="rating" id="rate-5" value="5" required>
                                        <label for="rate-5">★</label>

                                        <input type="radio" name="rating" id="rate-4" value="4">
                                        <label for="rate-4">★</label>

                                        <input type="radio" name="rating" id="rate-3" value="3">
                                        <label for="rate-3">★</label>

                                        <input type="radio" name="rating" id="rate-2" value="2">
                                        <label for="rate-2">★</label>

                                        <input type="radio" name="rating" id="rate-1" value="1">
                                        <label for="rate-1">★</label>

                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="review">
                                        Your Feedback
                                    </label>

                                    <textarea
                                        name="review"
                                        id="review"
                                        rows="5"
                                        placeholder="Share your experience with us..."
                                        required></textarea>
                                </div>

                                <div class="col-12">
                                    <button
                                        type="submit"
                                        name="submit_review"
                                        class="review-btn">
                                        Submit Your Review
                                        <span>→</span>
                                    </button>
                                </div>

                            </div>

                        </form>

                    </div>
                </div>
            </div>

        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@14.0.1/swiper-bundle.min.js"></script>

    <script src="../script.js"></script>


</body>

</html>