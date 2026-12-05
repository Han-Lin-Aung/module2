<?php
include("../connection.php");
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LUMÈ Admin | Delete & Update Service</title>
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
    $services = $conn->query("SELECT * FROM services");
    ?>



    <main>
        <section class="form_section py-5">
            <div class="container d-flex justify-content-center row row-cols-1 row-cols-md-2 row-cols-lg-3 gap-3">

                <!-- Right: Form Box -->
                <?php while ($service = $services->fetch_assoc()): ?>
                    <div class="card" style="width: 18rem;">
                        <img src="../photos/<?php echo $service["image"]; ?>" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h3 class="card-title"><?php echo $service["service_name"] ?></h3>
                            <h5 class="card-text"><?php echo $service["category"] ?></h5>
                            <p class="card-text"><?php echo $service["description"] ?></p>
                            <p class="card-text"><?php echo $service["price"] ?> MMKS</p>
                            <a href="delete_services.php?id=<?php echo $service['id']; ?>" class="btn btn-danger">Delete</a>
                            <a href="update_services.php?id=<?php echo $service['id']; ?>" class="btn btn-warning">Update</a>
                        </div>
                    </div>

                <?php endwhile; ?>

            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

    <script src="../script.js"></script>
</body>

</html>