<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../connection.php");

$registerError = "";

if (isset($_POST["submit"])) {
    $firstName = trim($_POST["firstname"] ?? "");
    $lastName  = trim($_POST["lastname"] ?? "");
    $email     = trim($_POST["email"] ?? "");
    $rawPass   = $_POST["password"] ?? "";

    if ($firstName === "" || $lastName === "" || $email === "" || $rawPass === "") {
        $registerError = "Please fill in all fields.";
    } elseif (strlen($rawPass) < 6) {
        $registerError = "Password must be at least 6 characters.";
    } else {
        $checkStmt = $conn->prepare("SELECT id FROM customers WHERE email = ? LIMIT 1");
        if (!$checkStmt) {
            exit("Prepare failed: " . $conn->error);
        }

        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $result = $checkStmt->get_result();

        if ($result && $result->num_rows > 0) {
            $registerError = "User Already Exists";
        } else {
            $password = password_hash($rawPass, PASSWORD_DEFAULT);

            $insertStmt = $conn->prepare(
                "INSERT INTO customers (firstname, lastname, email, password) VALUES (?, ?, ?, ?)"
            );
            if (!$insertStmt) {
                exit("Prepare failed: " . $conn->error);
            }

            $insertStmt->bind_param("ssss", $firstName, $lastName, $email, $password);

            if ($insertStmt->execute()) {
                $_SESSION["user_id"]    = $conn->insert_id;
                $_SESSION["user_name"]  = $firstName . " " . $lastName;
                $_SESSION["user_email"] = $email;

                $insertStmt->close();
                $checkStmt->close();
                header("Location: booking.php");
                exit;
            } else {
                $registerError = "Register Failed: " . $insertStmt->error;
            }
            $insertStmt->close();
        }
        $checkStmt->close();
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LUME | Register</title>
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





    <main>
        <section class="login_page">
            <h1 class="fw-bold fs-1">REGISTER</h1>
            <p class="fs-5">Home > Register</p>
        </section>


        <section class="form_section py-5">
            <div class="container d-flex justify-content-center">

                <!-- Right: Form Box -->
                <div class="col-12 col-lg-7">
                    <div class="form_right">
                        <h3>REGISTER</h3>
                        <p>If you have an account with us, please log in.</p>

                        <form method="post">
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    First Name
                                </label>
                                <input
                                    type="text"
                                    name="firstname"
                                    id="name"
                                    class="form-control"
                                    placeholder="First Name"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    Last Name
                                </label>
                                <input
                                    type="text"
                                    name="lastname"
                                    id="name"
                                    class="form-control"
                                    placeholder="Last name"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    Email
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    Password
                                </label>
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control"
                                    placeholder="Enter your password"
                                    minlength="6"
                                    required>
                            </div>

                            <div class="mb-3 form-check">
                                <input
                                    type="checkbox"
                                    class="form-check-input"
                                    id="check" required>
                                <label class="form-check-label" for="check">
                                    I agree to the terms and conditions
                                </label>
                            </div>

                            <button type="submit" name="submit" class="submit_btn">
                                Register
                            </button>


                        </form>
                    </div>
                </div>

            </div>
        </section>

    </main>

    <?php include("footer.php") ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

    <script src="../script.js"></script>
</body>

</html>