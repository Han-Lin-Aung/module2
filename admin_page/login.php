<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION["admin_logged_in"])) {
    header("Location: index.php");
    exit;
}

$adminUser = "lumeadmin";
$adminPass = "lume@135";
$loginError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === $adminUser && $password === $adminPass) {
        session_regenerate_id(true);
        $_SESSION["admin_logged_in"] = true;
        $_SESSION["admin_username"] = $adminUser;

        header("Location: index.php");
        exit;
    } else {
        $loginError = "Invalid admin username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUMÈ | Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">
    <style>
        body {
            width: 100%;
            min-height: 100vh;
            margin: 0;
            background-image:
                linear-gradient(135deg, rgba(45, 20, 32, 0.52), rgba(90, 32, 55, 0.58)),
                url("../image/login.jpg");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: #2d2227;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .lume-login-wrapper {
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.75);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(32, 12, 22, 0.28);
        }

        .lume-top-banner {
            background: linear-gradient(135deg, #cf829e 0%, #8f3f60 65%, #5a2037 100%);
            color: #ffffff;
            padding: 28px 32px 24px;
            text-align: center;
        }

        .lume-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .lume-brand-title {
            font-size: 1.85rem;
            font-weight: 700;
            letter-spacing: 2.5px;
            margin: 0 0 4px;
        }

        .lume-form-panel {
            padding: 30px 32px 32px;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.88rem;
            color: #4a3740;
            margin-bottom: 6px;
        }

        .input-group-text {
            background-color: #fdf5f8;
            border: 1.5px solid #e8d5de;
            border-right: none;
            color: #b86283;
            border-radius: 12px 0 0 12px;
            padding: 0 13px;
        }

        .form-control {
            border: 1.5px solid #e8d5de;
            border-left: none;
            padding: 11px 14px;
            font-size: 0.94rem;
            color: #2d2227;
            background-color: #ffffff;
            border-radius: 0 12px 12px 0;
        }

        .form-control:focus {
            border-color: #cf829e;
            box-shadow: none;
        }

        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control,
        .input-group:focus-within .toggle-pass-btn {
            border-color: #cf829e;
        }

        .password-input {
            border-right: none;
            border-radius: 0;
        }

        .toggle-pass-btn {
            background-color: #ffffff;
            border: 1.5px solid #e8d5de;
            border-left: none;
            color: #8b727d;
            border-radius: 0 12px 12px 0;
            padding: 0 14px;
            cursor: pointer;
        }

        .toggle-pass-btn:hover {
            color: #5a2037;
        }

        .lume-submit-btn {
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

        .lume-submit-btn:hover {
            background: linear-gradient(135deg, #c27190 0%, #9e4c6c 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(158, 76, 108, 0.32);
        }
    </style>
</head>

<body>

    <div class="lume-login-wrapper">
        <div class="lume-top-banner">
            <span class="lume-badge">Admin Portal</span>
            <h1 class="lume-brand-title">LUMÈ</h1>
            <p class="mb-0 small opacity-90">Sign in to manage salon bookings &amp; appointments.</p>
        </div>

        <div class="lume-form-panel">
            <?php if ($loginError !== ""): ?>
                <div class="alert alert-danger py-2 small rounded-3 mb-3">
                    <i class="ri-error-warning-line me-1"></i>
                    <?= htmlspecialchars($loginError, ENT_QUOTES, "UTF-8"); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="username" class="form-label">Admin Username</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="ri-user-settings-line"></i>
                        </span>
                        <input
                            type="text"
                            name="username"
                            id="username"
                            class="form-control"
                            placeholder="Enter admin username"
                            required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="ri-lock-2-line"></i>
                        </span>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control password-input"
                            placeholder="Enter admin password"
                            required>
                        <button type="button" class="toggle-pass-btn" id="togglePass" aria-label="Show password">
                            <i class="ri-eye-line" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="lume-submit-btn">
                    Sign In to Admin Panel
                </button>
            </form>
        </div>
    </div>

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