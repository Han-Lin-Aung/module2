<?php

include "../connection.php";

$sql = "SELECT * FROM customers_reviews ORDER BY created_date DESC";

$reviews = $conn->query($sql);

if (!$reviews) {
    die("Fetch Error: " . $conn->error);
}

?>

<?php
header("Location: userpage/index.php");
exit();
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LUME | Home</title>
    <link rel="stylesheet" href="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">

    <!-- Swiper.js -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@14.0.1/swiper-bundle.min.css" />
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <?php include("header.php") ?>

    <main>
        <section class="homepage d-flex justify-content-center">

            <div class="swiper mySwiper">

                <div class="swiper-wrapper">

                    <div class="swiper-slide">
                        <img src="../image/slide1.jpg" alt="Slide 1">
                    </div>

                    <div class="swiper-slide">
                        <img src="../image/slide2.jpg" alt="Slide 2">
                    </div>

                </div>

                <div class="swiper-button-next next_btn"></div>
                <div class="swiper-button-prev prev_btn"></div>

            </div>

            <div class="homeintro position-absolute top-50 z-2 w-75 h-auto">
                <h1>Experience The best <br> - Beauty Services</h1>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Aperiam praesentium animi magnam corporis voluptas, dolorem maiores </p>

                <div class="homebtn d-flex gap-3 mt-3">
                    <a href="" class="booking_btn">Book Now</a>
                    <a href="" class="services_btn">Services</a>
                </div>
            </div>

        </section>

        <section class="services w-100 h-100 ">
            <div class="services_title text-center mt-4">
                <h1>Our Services</h1>
                <p>You Will Like To Look Like Godds Every Day!</p>
            </div>

            <div class="swiper Services_mySwiper">
                <div class="services_swiper swiper-wrapper">
                    <div class="swiper-slide services_slide">
                        <div class="image">
                            <img src="../image/face_tratement.jpg" alt="">
                        </div>
                        <div class="letter">
                            <h3>Radiant Face Treatment</h3>
                            <p>A relaxing designed to deeply cleanse, nourish, and refresh your skin while restoring its natural moisture, softness, and healthy-looking glow.</p>
                        </div>
                    </div>
                    <div class="swiper-slide services_slide">
                        <div class="image">
                            <img src="../image/back.jpg" alt="">
                        </div>

                        <div class="letter">
                            <h3>Relax, Refresh & Renew</h3>
                            <p>Enjoy a soothing back treatment designed to relax your body, refresh your skin, and leave you feeling renewed and confident.</p>
                        </div>
                    </div>
                    <div class="swiper-slide services_slide">
                        <div class="image">
                            <img src="../image/marset.jpg" alt="">
                        </div>

                        <div class="letter">
                            <h3>Beauty Treatment</h3>
                            <p>Experience carefully crafted treatments, professional care, and a relaxing atmosphere created to make every visit feel special.</p>
                        </div>
                    </div>

                    <div class="swiper-slide services_slide">
                        <div class="image">
                            <img src="../image/face_tratement.jpg" alt="">
                        </div>

                        <div class="letter">
                            <h3>Radiant Face Treatment</h3>
                            <p>A relaxing designed to deeply cleanse, nourish, and refresh your skin while restoring its natural moisture, softness, and healthy-looking glow.</p>
                        </div>
                    </div>

                    <div class="swiper-slide services_slide">
                        <div class="image">
                            <img src="../image/back.jpg" alt="">
                        </div>

                        <div class="letter">
                            <h3>Relax, Refresh & Renew</h3>
                            <p>Enjoy a soothing back treatment designed to relax your body, refresh your skin, and leave you feeling renewed and confident.</p>
                        </div>
                    </div>

                    <div class="swiper-slide services_slide">
                        <div class="image">
                            <img src="../image/marset.jpg" alt="">
                        </div>

                        <div class="letter">
                            <h3>Beauty Treatment</h3>
                            <p>Experience carefully crafted treatments, professional care, and a relaxing atmosphere created to make every visit feel special.</p>
                        </div>
                    </div>

                </div>
                <div class="see_all_services mt-3 d-flex justify-content-center">
                    <a href="service.php" class=" service_all_btn rounded-2 px-3 py-2">See all services</a>
                </div>
                <div class="swiper-pagination"></div>

                <div class="swiper-button-next next_btn"></div>
                <div class="swiper-button-prev prev_btn"></div>
            </div>

            <div class="services_container container py-5">

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">

                    <!-- Card 1 -->
                    <div class="col">
                        <div class="card rounded-4 p-2 h-100">
                            <img src="../image/body_massage.jpeg" class="card-img-top" alt="">

                            <div class="card-body">
                                <h5 class="card-title">Body Massage</h5>
                                <p class="card-text text-secondary">Visual: A peaceful massage scene with soft cream and blush-pink colors.</p>
                                <h5>Relax Your Body & Mind</h5>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col">
                        <div class="card rounded-4 p-2 h-100">
                            <img src="../image/facial_treatment.jpeg" class="card-img-top" alt="...">

                            <div class="card-body">
                                <h5 class="card-title">Facial Treatment</h5>
                                <p class="card-text text-secondary">Visual: A relaxed woman wearing a facial mask with skincare elements.</p>
                                <h5>Refresh Your Natural Glow</h5>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col">
                        <div class="card rounded-4 p-2 h-100">
                            <img src="../image/facial_treatment1.jpeg" class="card-img-top" alt="...">

                            <div class="card-body">
                                <h5 class="card-title">Beauty Care</h5>
                                <p class="card-text text-secondary">Visual: A woman holding a beauty mirror with subtle flowers and skincare details.</p>
                                <h5>Your Beauty, Our Care</h5>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="col">
                        <div class="card rounded-4 p-2 h-100">
                            <img src="../image/hair_treatment.jpeg" class="card-img-top" alt="...">

                            <div class="card-body">
                                <h5 class="card-title">Hair Treatment</h5>
                                <p class="card-text text-secondary">Visual: A woman with beautiful, flowing hair and a soft pink accent.</p>
                                <h5>Healthy Hair, Beautiful You</h5>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>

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

            <!-- Section Heading -->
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

                                        <!-- Card Header -->
                                        <div class="review-card-top">
                                            <span class="quote-icon">“</span>
                                            <div class="review-stars">
                                                <?= str_repeat("★", $rating) . str_repeat("☆", 5 - $rating); ?>
                                            </div>
                                        </div>

                                        <!-- Review Text -->
                                        <p class="review-text">
                                            <?= htmlspecialchars($review['review'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                        </p>

                                        <div class="review-divider"></div>

                                        <!-- Customer Information -->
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

    <script src="https://cdn.jsdelivr.net/npm/swiper@14.0.1/swiper-bundle.min.js"></script>

    <script src="../script.js"></script>
</body>

</html>