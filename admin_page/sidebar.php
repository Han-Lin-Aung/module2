<!-- Mobile / Tablet Header -->
<div class="admin-topbar d-none justify-content-between p-2">
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="ri-menu-line"></i>
    </button>

    <h4>LUMÈ</h4>
</div>

<!-- Sidebar -->
<aside class="admin-sidebar">

    <button class="sidebar-close" id="sidebarClose">
        <i class="ri-menu-line"></i>
    </button>

    <!-- Brand -->
    <div class="sidebar-logo">
        <a href="dashboard.html">LUMÈ<span>.</span></a>
        <p>BEAUTY & WELLNESS</p>
    </div>

    <!-- Admin Profile -->
    <div class="admin-profile">
        <div class="admin-avatar">
            <i class="bi bi-person-fill"></i>
        </div>

        <div class="admin-info">
            <h6>Welcome Back!</h6>
            <span>Administrator</span>
        </div>

        <i class="bi bi-three-dots-vertical profile-more"></i>
    </div>

    <!-- Navigation -->
    <?php
    $currentPage = basename($_SERVER["PHP_SELF"]);
    ?>
    <nav class="sidebar-menu">

        <span class="menu-heading">WORKSPACE</span>

        <a href="index.php" class="sidebar-link <?= ($currentPage === 'index.php') ? 'active' : ''; ?>">
            <i class="ri-dashboard-line"></i>
            <span>Dashboard</span>
        </a>

        <a href="admin_bookings.php" class="sidebar-link <?= ($currentPage === 'admin_bookings.php') ? 'active' : ''; ?>">
            <i class="ri-calendar-check-line"></i>
            <span>Bookings</span>
        </a>

        <a href="create_services.php" class="sidebar-link <?= ($currentPage === 'create_services.php') ? 'active' : ''; ?>">
            <i class="ri-magic-line"></i>
            <span>Create_Services</span>
        </a>

        <a href="delete_page.php" class="sidebar-link <?= ($currentPage === 'delete_page.php') ? 'active' : ''; ?>">
            <i class="ri-group-line"></i>
            <span>Delete_Services</span>
        </a>

        <a href="update_services.php" class="sidebar-link <?= ($currentPage === 'update_services.php') ? 'active' : ''; ?>">
            <i class="ri-group-line"></i>
            <span>Update_Services</span>
        </a>

        <a href="customer_contact.php" class="sidebar-link <?= ($currentPage === 'customer_contact.php') ? 'active' : ''; ?>">
            <i class="ri-chat-3-line"></i>
            <span>Feedback &amp; Contact</span>
        </a>

        <a href="customer_review.php" class="sidebar-link <?= ($currentPage === 'customer_review.php') ? 'active' : ''; ?>">
            <i class="ri-star-smile-line"></i>
            <span>Customer Reviews</span>
        </a>

    </nav>

    <!-- Help Card -->
    <div class="sidebar-help">
        <div class="help-icon">
            <i class="ri-customer-service-2-line"></i>
        </div>

        <h6>Need Assistance?</h6>

        <p>We're here to help you manage your beauty business.</p>

        <a href="#">
            Get Support <i class="bi bi-arrow-up-right"></i>
        </a>
    </div>

    <!-- Bottom -->
    <div class="sidebar-bottom">

        <?php
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_GET["admin_logout"])) {
            unset($_SESSION["admin_logged_in"], $_SESSION["admin_username"]);
            header("Location: login.php");
            exit;
        }
        ?>

        <a href="signout.php?logout" class="sidebar-link logout-link">
            <i class="ri-logout-box-line"></i>
            <span>Sign Out</span>
        </a>

        <div class="sidebar-footer">
            <span>© 2026 LUMÈ</span>
            <span>Made with care</span>
        </div>

    </div>

</aside>

<!-- Overlay MUST be outside aside -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>