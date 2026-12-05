<div class="headintro d-none text-white p-2 d-lg-flex align-items-center justify-content-between position-relative">

    <div class="left_side d-flex gap-3">

        <div class="phone d-flex align-items-center gap-2">
            <i class="ri-phone-line"></i>
            <p class="mb-0">+95 40993 4491</p>
        </div>

        <div class="address d-flex align-items-center gap-2">
            <i class="ri-map-pin-line"></i>
            <p class="mb-0">6701 Democracy Blvd, Suite 300, USA</p>
        </div>

    </div>

    <div class="right_side ">
        <div class="icon fs-4 me-4">
            <a href="index.php">
                <i class="ri-facebook-fill"></i>
            </a>
            <a href="index.php">
                <i class="ri-twitter-line text-info"></i>
            </a>
            <a href="index.php">
                <i class="ri-instagram-line text-danger"></i>
            </a>
            <a href="index.php">
                <i class="ri-linkedin-fill text-info"></i>
            </a>
            <a href="index.php">
                <i class="ri-youtube-fill text-danger"></i>
            </a>
        </div>
    </div>

</div>


<nav class="navbar navbar-expand-lg shadow-sm  bg-body-tertiary rounded  bg-body-tertiary position-sticky top-0 z-3">
    <div class="container-fluid ">
        <a class="navbar-brand fs-3" href="#">LUMÈ</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav mx-auto gap-3">
                <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                <a class="nav-link" href="service.php">Services</a>
                <a class="nav-link" href="contact.php">Contact</a>
                <?php
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                ?>

                <?php if (isset($_SESSION["user_id"])): ?>
                    <a href="logout.php?logout" class="nav-link">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="nav-link">Login</a>
                <?php endif; ?>
            </div>

            <div class="btn">
                <a href="booking.php" class="text-decoration-none text-black btn btn-outline-warning">Book Now</a>
            </div>

            <div class="btn">
                <a href="customer_review_form.php" class="text-decoration-none text-black btn btn-outline-warning">Review From</a>
            </div>
        </div>
    </div>
</nav>