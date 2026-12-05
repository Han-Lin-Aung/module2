<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../connection.php");

$loginError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $loginError = "Please Enter Email and Password!";
    } else {
        $stmt = $conn->prepare("SELECT id, firstname, lastname, email, password FROM customers WHERE email = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $user = $result->fetch_assoc()) {
                $passwordOk = password_verify($password, $user["password"]) || ($password === $user["password"]);

                if ($passwordOk) {
                    $_SESSION["user_id"] = $user["id"];
                    $_SESSION["user_name"] = trim($user["firstname"] . " " . $user["lastname"]);
                    $_SESSION["user_email"] = $user["email"];

                    header("Location: booking.php");
                    exit;
                } else {
                    $loginError = "Wrong password.";
                }
            } else {
                $loginError = "Account not found.";
            }
            $stmt->close();
        } else {
            $loginError = "Database query error: " . $conn->error;
        }
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LUME | Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">

    <!-- Swiper.js -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <link rel="stylesheet" href="../style.css">

    <style>
        .lume-login-form .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #4a3740;
            margin-bottom: 6px;
        }

        .lume-login-form .lume-input-group .input-group-text {
            background-color: #fdf5f8;
            border: 1.5px solid #e8d5de;
            border-right: none;
            color: #b86283;
            border-radius: 12px 0 0 12px;
            padding: 0 13px;
        }

        .lume-login-form .lume-input-group .form-control {
            border: 1.5px solid #e8d5de;
            border-left: none;
            padding: 11px 14px;
            font-size: 0.94rem;
            color: #2d2227;
            background-color: #ffffff;
            border-radius: 0 12px 12px 0;
        }

        .lume-login-form .lume-input-group .form-control:focus {
            border-color: #cf829e;
            box-shadow: none;
        }

        .lume-login-form .lume-input-group:focus-within .input-group-text,
        .lume-login-form .lume-input-group:focus-within .form-control,
        .lume-login-form .lume-input-group:focus-within .toggle-pass-btn {
            border-color: #cf829e;
        }

        .lume-login-form .password-input {
            border-right: none;
            border-radius: 0;
        }

        .lume-login-form .toggle-pass-btn {
            background-color: #ffffff;
            border: 1.5px solid #e8d5de;
            border-left: none;
            color: #8b727d;
            border-radius: 0 12px 12px 0;
            padding: 0 14px;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .lume-login-form .toggle-pass-btn:hover {
            color: #5a2037;
        }

        .lume-login-form .form-check-input:checked {
            background-color: #cf829e;
            border-color: #cf829e;
        }

        .lume-login-form .form-check-input:focus {
            border-color: #cf829e;
            box-shadow: 0 0 0 0.2rem rgba(207, 130, 158, 0.22);
        }

        .lume-login-form .submit_btn {
            width: 100%;
            border: none;
            border-radius: 12px;
            padding: 12px 16px;
            background: linear-gradient(135deg, #cf829e 0%, #b86283 100%);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.96rem;
            letter-spacing: 0.4px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .lume-login-form .submit_btn:hover {
            background: linear-gradient(135deg, #c27190 0%, #9e4c6c 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(158, 76, 108, 0.28);
        }

        .lume-login-form .linkunderline {
            color: #9e4c6c;
            font-weight: 600;
            text-decoration: none;
        }

        .lume-login-form .linkunderline:hover {
            color: #5a2037;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <?php include("header.php") ?>

    <main>
        <section class="login_page">
            <h1 class="fw-bold fs-1">Login</h1>
            <p class="fs-5">Home > Login</p>
        </section>

        <section class="form-section py-5">
            <div class="container">
                <div class="row align-items-center g-4">

                    <!-- Left: Letter Box -->
                    <div class="col-12 col-lg-5">
                        <div class="form_left">
                            <span class="subtitle">GET IN TOUCH</span>

                            <h2>Let's Talk About Your Beauty</h2>

                            <p>
                                We would love to hear from you.
                                Contact us for more information about
                                our beauty and wellness services.
                            </p>

                            <div class="letter_info">
                                <h5>Why Choose LUMÈ?</h5>
                                <p>
                                    Relax, refresh, and feel confident
                                    with our professional beauty services.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Form Box -->
                    <div class="col-12 col-lg-7">
                        <div class="form_right">
                            <h3>LOGIN</h3>
                            <p>If you have an account with us, please log in.</p>

                            <?php if ($loginError !== ""): ?>
                                <div class="alert alert-danger">
                                    <?= htmlspecialchars($loginError, ENT_QUOTES, "UTF-8"); ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="" class="lume-login-form">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <div class="input-group lume-input-group">
                                        <span class="input-group-text">
                                            <i class="ri-user-line"></i>
                                        </span>
                                        <input
                                            type="text"
                                            name="name"
                                            id="name"
                                            class="form-control"
                                            placeholder="Enter your name"
                                            required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <div class="input-group lume-input-group">
                                        <span class="input-group-text">
                                            <i class="ri-mail-line"></i>
                                        </span>
                                        <input
                                            type="email"
                                            name="email"
                                            id="email"
                                            class="form-control"
                                            placeholder="Enter your email"
                                            required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="input-group lume-input-group">
                                        <span class="input-group-text">
                                            <i class="ri-lock-2-line"></i>
                                        </span>
                                        <input
                                            type="password"
                                            name="password"
                                            id="password"
                                            class="form-control password-input"
                                            placeholder="Enter your password"
                                            required>
                                        <button type="button" class="toggle-pass-btn" id="togglePass" aria-label="Show password">
                                            <i class="ri-eye-line" id="toggleIcon"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="mb-3 form-check">
                                    <input
                                        type="checkbox"
                                        class="form-check-input"
                                        id="check"
                                        required>
                                    <label class="form-check-label small text-muted" for="check">
                                        I agree to the terms and conditions
                                    </label>
                                </div>

                                <button type="submit" class="submit_btn mb-3">
                                    Login
                                </button>

                                <p class="text-center small text-muted mb-0">
                                    Don't have an account?
                                    <a class="linkunderline" href="register.php">
                                        Register Now
                                    </a>
                                </p>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>

    <?php include("footer.php") ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

    <script>
        const togglePass = document.getElementById("togglePass");
        const passwordInput = document.getElementById("password");
        const toggleIcon = document.getElementById("toggleIcon");

        togglePass.addEventListener("click", function() {
            const isPassword = passwordInput.type === "password";
            passwordInput.type = isPassword ? "text" : "password";
            toggleIcon.className = isPassword ? "ri-eye-off-line" : "ri-eye-line";
        });
    </script>
</body>

</html>