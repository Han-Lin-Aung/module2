<?php
session_start();

include("../connection.php");
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LUME | Service</title>
    <link rel="stylesheet" href="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">

    <!-- Swiper.js -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <link rel="stylesheet" href="../style.css">
</head>

<style>
    .lume-services-section {
        background-color: #faf7f8;
    }

    .lume-service-card {
        background: #ffffff;
        border: 1px solid #efe3e8;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 26px rgba(90, 32, 55, 0.05);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .lume-service-card:hover {
        transform: translateY(-5px);
        border-color: #dfb7c7;
        box-shadow: 0 16px 34px rgba(90, 32, 55, 0.11);
    }

    .lume-img-wrap {
        position: relative;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        background-color: #fdf5f8;
    }

    .lume-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }

    .lume-service-card:hover .lume-img-wrap img {
        transform: scale(1.05);
    }

    .lume-service-body {
        padding: 20px 22px 22px;
    }

    .lume-category-badge {
        display: inline-block;
        background-color: #fdf0f5;
        color: #9e4c6c;
        border: 1px solid #eed6e0;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        padding: 4px 12px;
        border-radius: 999px;
        margin-bottom: 10px;
    }

    .lume-service-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2d2227;
        margin-bottom: 8px;
    }

    .lume-service-desc {
        font-size: 0.92rem;
        line-height: 1.55;
        color: #6b5660;
        margin-bottom: 18px;
    }

    .lume-price-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        padding-top: 14px;
        border-top: 1px solid #f4eaee;
    }

    .lume-price-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #8b727d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .lume-price-value {
        font-size: 1.15rem;
        font-weight: 700;
        color: #9e4c6c;
        margin: 0;
    }

    .lume-price-currency {
        font-size: 0.82rem;
        font-weight: 600;
        color: #8b727d;
        margin-left: 3px;
    }
</style>

<body>
    <?php include("header.php") ?>

    <?php
    $services = $conn->query("SELECT * FROM services");
    ?>

    <main>
        <section class="services w-100 h-100 ">
            <div class="login_page">
                <h1 class="fw-bold fs-1">Services</h1>
                <p class="fs-5">Home > Services</p>
            </div>

            <div class="services_title text-center mt-4">
                <h1>Our Services</h1>
                <p>You Will Like To Look Like Godds Every Day!</p>
            </div>

            <div class="form-section lume-services-section py-5">
                <div class="container">
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

                        <?php while ($service = $services->fetch_assoc()): ?>
                            <div class="col">
                                <div class="card lume-service-card h-100">

                                    <div class="lume-img-wrap">
                                        <img
                                            src="../photos/<?php echo htmlspecialchars($service['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                            alt="<?php echo htmlspecialchars($service['service_name'], ENT_QUOTES, 'UTF-8'); ?>">
                                    </div>

                                    <div class="card-body lume-service-body d-flex flex-column">
                                        <div>
                                            <span class="lume-category-badge">
                                                <?php echo htmlspecialchars($service['category'], ENT_QUOTES, 'UTF-8'); ?>
                                            </span>

                                            <h3 class="lume-service-title">
                                                <?php echo htmlspecialchars($service['service_name'], ENT_QUOTES, 'UTF-8'); ?>
                                            </h3>

                                            <p class="lume-service-desc">
                                                <?php echo htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8'); ?>
                                            </p>
                                        </div>

                                        <div class="lume-price-row mt-auto">
                                            <span class="lume-price-label">Treatment Price</span>
                                            <h5 class="lume-price-value">
                                                <?php echo number_format((float) $service['price']); ?><span class="lume-price-currency">MMKS</span>
                                            </h5>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        <?php endwhile; ?>

                    </div>
                </div>
            </div>

            <section class="give_services">
                <div class=" give_services_inst">
                    <h1 class="fs-1">Glow From Within.</h1>
                    <h3 class="text-secondary fst-italic fs-5">Modern elegant heading — Cormorant Garamond</h3>
                    <p class="fs-4">Discover thoughtful treatments that bring out your natural beauty and leave you feeling renewed.</p>
                </div>
            </section>


            <?php
            $sql = "SELECT * FROM customers_reviews ORDER BY created_date DESC";
            $result = $conn->query($sql);

            $reviews = [];

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $reviews[] = $row;
                }
            }
            ?>

            <section class="customer-review-section">

                <div class="review-heading">
                    <span>CLIENT TESTIMONIALS</span>
                    <h2>What Our Clients Say</h2>
                    <p>Real experiences from our lovely customers.</p>
                </div>

                <?php if (!empty($reviews)): ?>

                    <div class="review-marquee">
                        <div class="review-track">

                            <?php for ($repeat = 0; $repeat < 2; $repeat++): ?>
                                <?php foreach ($reviews as $review): ?>

                                    <?php
                                    $customerName = $review['customer_name'] ?? 'Guest';
                                    $firstChar = mb_strtoupper(
                                        mb_substr($customerName, 0, 1, 'UTF-8'),
                                        'UTF-8'
                                    );
                                    $rating = max(0, min(5, (int) ($review['rating'] ?? 5)));
                                    $date = $review['created_date'] ?? $review['created_at'] ?? null;
                                    ?>

                                    <div class="review-slide">
                                        <div class="review-card">

                                            <div class="review-card-top">
                                                <span class="quote-icon">“</span>
                                                <div class="review-stars">
                                                    <?= str_repeat("★", $rating) . str_repeat("☆", 5 - $rating); ?>
                                                </div>
                                            </div>

                                            <p class="review-text">
                                                <?= htmlspecialchars($review['review'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                            </p>

                                            <div class="review-divider"></div>

                                            <div class="customer-details">
                                                <div class="customer-avatar">
                                                    <?= htmlspecialchars($firstChar, ENT_QUOTES, 'UTF-8'); ?>
                                                </div>

                                                <div class="customer-info">
                                                    <h3>
                                                        <?= htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8'); ?>
                                                    </h3>
                                                    <span>
                                                        <?= $date ? date("M d, Y", strtotime($date)) : ""; ?>
                                                    </span>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                <?php endforeach; ?>
                            <?php endfor; ?>

                        </div>
                    </div>

                <?php else: ?>

                    <div class="no-reviews">
                        <span>♡</span>
                        <h3>No Reviews Yet</h3>
                        <p>Be the first to share your experience with LUMÈ.</p>
                    </div>

                <?php endif; ?>

            </section>
    </main>

    <?php include("footer.php") ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

    <script src="../script.js"></script>
</body>

</html>