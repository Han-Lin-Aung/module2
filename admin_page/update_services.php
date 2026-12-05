<?php
include("../connection.php");
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LUME</title>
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
    if (isset($_GET['id'])) {

        $id = $_GET['id'];

        $services = $conn->query("SELECT * FROM services WHERE id=$id");

        $service = $services->fetch_assoc();

        $media = __DIR__ . "/../photos/";

        if (isset($_POST['submit'])) {

            $services_name = $_POST['service_title'];
            $category = $_POST['category'];
            $description = $_POST['description'];
            $price = $_POST['price'];

            $image = $service['image'];

            if (!empty($_FILES["image"]["name"])) {

                $image = time() . "_" . basename($_FILES['image']['name']);

                move_uploaded_file(
                    $_FILES['image']['tmp_name'],
                    $media . $image
                );
            }

            $conn->query("UPDATE services SET image='$image',service_name='$services_name',category='$category',description='$description',price='$price' WHERE id=$id
        ");

            header("location:delete_page.php");
            exit;
        }
    }
    ?>

    <main>
        <section class="form_section py-5">
            <div class="container d-flex justify-content-center">

                <!-- Right: Form Box -->
                <div class="col-12 col-lg-7">
                    <div class="form_right">
                        <h3>Update Services</h3>
                        <p>Update a beauty & wellness service to LUMÈ.</p>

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
                                    value="<?php echo $service['service_name'] ?>"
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
                                    value="<?php echo $service['category'] ?>"
                                    placeholder="Eg.Facial care"
                                    required>
                            </div>


                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    Prices
                                </label>
                                <input
                                    type="text"
                                    name="price"
                                    id="name"
                                    class="form-control"
                                    value="<?php echo $service['price'] ?>"
                                    placeholder="Eg.Facial care"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="" class="form-label">
                                    Description
                                </label>
                                <textarea name="description" id="" rows="4" class="form-control" placeholder="Enter the description"><?php echo $service['description'] ?></textarea>
                            </div>

                            <button type="submit" name="submit" class="submit_btn">
                                Comfirm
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