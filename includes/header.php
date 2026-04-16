<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : "Athani PU Institute | Advanced Management Studies"; ?></title>
    <!-- Assets -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <!-- Main Header -->
    <header class="main-header">
        <div class="container header-inner">
            <a href="index.php" class="logo">
                <img src="assets/images/logo.jpeg" alt="Athani Logo">
                <div class="logo-text">
                    ATHANI <span>PU INSTITUTE</span>
                </div>
            </a>

            <nav class="nav-menu">
                <?php
                $current_page = basename($_SERVER['PHP_SELF']);
                ?>
                <ul class="nav-list">
                    <li class="nav-item <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>"><a href="index.php">Home</a></li>
                    <li class="nav-item <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>"><a href="about.php">About</a></li>
                    <li class="nav-item <?php echo ($current_page == 'courses.php') ? 'active' : ''; ?>"><a href="courses.php">Academics</a></li>
                    <li class="nav-item <?php echo ($current_page == 'events.php') ? 'active' : ''; ?>"><a href="events.php">Events</a></li>
                    <li class="nav-item <?php echo ($current_page == 'gallery.php') ? 'active' : ''; ?>"><a href="gallery.php">Gallery</a></li>
                    <li class="nav-item <?php echo ($current_page == 'notices.php') ? 'active' : ''; ?>"><a href="notices.php">Notices</a></li>
                    <li class="nav-item <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>"><a href="contact.php">Contact</a></li>
                    <li class="nav-item <?php echo ($current_page == 'login.php') ? 'active' : ''; ?>"><a href="login.php">Login</a></li>
                </ul>

                <div class="mobile-menu-btn">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>
