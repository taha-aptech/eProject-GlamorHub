<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Glammer Hub</title>
    <link rel="icon" href="img/logo.png">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=PT+Serif:wght@400;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>

    <!-- Spinner Start -->
    <!-- <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center" style="background-color:black;">
        <div class="spinner-grow text-primary" role="status"></div>
    </div> -->
    <!-- Spinner End -->


    <!-- Navbar start -->
   <!-- Navbar start -->
<?php session_start(); ?>
<div class="container-fluid sticky-top px-0">
    <div class="container-fluid bg-light" style="z-index: 9;">
        <div class="container px-0">
            <nav class="navbar navbar-light navbar-expand-xl">
                <!-- Logo -->
                <a href="index.php" class="navbar-brand">
                    <img src="img/logo.png" style="width:180px; height:50px; object-fit:cover;" alt="Logo">
                </a>

                <!-- Toggle (mobile) -->
                <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars text-primary"></span>
                </button>

                <!-- Links + Actions -->
                <div class="collapse navbar-collapse bg-light py-3" id="navbarCollapse">
                    <!-- Centered Nav Links -->
                    <div class="navbar-nav mx-auto text-center">
                        <a href="index.php" class="nav-item nav-link active">Home</a>
                        <a href="about.php" class="nav-item nav-link">About</a>
                        <a href="services.php" class="nav-item nav-link">Services</a>
                        <a href="price.php" class="nav-item nav-link">Price</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu m-0 bg-secondary rounded-0">
                                <a href="team.php" class="dropdown-item">Team</a>
                                <a href="testimonial.php" class="dropdown-item">Testimonial</a>
                                <a href="gallery.php" class="dropdown-item">Gallery</a>
                                <a href="404.php" class="dropdown-item">404 Page</a>
                            </div>
                        </div>
                        <a href="contact.php" class="nav-item nav-link">Contact Us</a>
                    </div>

                    <!-- Right Side: User Section -->
                    <div class="d-flex align-items-center">
                        <?php if (isset($_SESSION['client_id'])): ?>
                            <span class="me-2 fw-semibold">Hi, <?= htmlspecialchars($_SESSION['client_name']); ?></span>
                            <a href="appointment.php" class="btn btn-sm btn-primary rounded-pill px-3 me-2">Book</a>
                            <a href="logout.php" class="btn btn-sm btn-outline-danger rounded-pill px-3">Logout</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-sm btn-primary rounded-pill px-3 me-2">Login</a>
                            <a href="signup.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Signup</a>
                        <?php endif; ?>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</div>
<!-- Navbar End -->


