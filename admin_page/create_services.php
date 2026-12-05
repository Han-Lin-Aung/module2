<?php
include("../connection.php");
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LUMÈ Admin | Create Services</title>
    <link rel="stylesheet" href="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">

    <!-- Swiper.js -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <?php include("sidebar.php") ?>

    <?php
    $media = __DIR__ . "/../photos/";
    if (isset($_POST['submit'])) {
        $services_name = $_POST['service_title'];
        $category = $_POST['category'];
        $price = $_POST['price'];
        $description = $_POST['description'];
        $image = null;
        if (!empty($_FILES['image'])) {
            $image = time() . "_" . basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], $media . $image);
        }


        $stmt = $conn->prepare("
        INSERT INTO services (image, service_name, category, price, description)
        VALUES (?, ?, ?, ?, ?)
    ");
        $stmt->bind_param("sssds", $image, $services_name, $category, $price, $description);
        if ($stmt->execute()) {
            $stmt->close();
            header("Location: create_services.php");
            exit;
        } else {
            echo "Insert Error: " . $stmt->error;
            $stmt->close();
        }
    }


    ?>

    <main>
        <section class="form_section py-5">
            <div class="container d-flex justify-content-center">

                <!-- Right: Form Box -->
                <div class="col-12 col-lg-7">
                    <div class="form_right">
                        <h3>Create Services</h3>
                        <p>Add a new beauty & wellness service to LUMÈ.</p>

                        <form method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    Add Image
                                </label>
                                <input
                                    type="file"
                                    name="image"
                                    id="name"
                                    class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    Service Title
                                </label>
                                <input
                                    type="text"
                                    name="service_title"
                                    id="name"
                                    class="form-control"
                                    placeholder="Eg.Facial Treatement"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    Category
                                </label>
                                <input
                                    type="text"
                                    name="category"
                                    id="name"
                                    class="form-control"
                                    placeholder="Eg.Facial care"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label">Prices</label>
                                <input
                                    type="text"
                                    name="price"
                                    id="name"
                                    class="form-control"
                                    placeholder="Eg. 25 MMKS"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">
                                    Description
                                </label>
                                <textarea name="description" id="" rows="4" class="form-control" placeholder="Enter the description"></textarea>
                            </div>

                            <button type="submit" name="submit" class="submit_btn">
                                Create
                            </button>


                        </form>
                    </div>
                </div>

            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

    <script src="../script.js"></script>
</body>

</html>