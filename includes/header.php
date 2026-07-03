<?php
/**
 * includes/header.php
 * Global site header & navbar — Bootstrap 5 dark sticky navbar
 * $page_title must be set in the including file before this include.
 */

// Determine active page for nav link highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AI-Solutions — AI-powered software solutions, virtual assistant services, and rapid prototyping for industries worldwide. Based in Kathmandu, Nepal.">
    <meta name="keywords" content="AI solutions, artificial intelligence, virtual assistant, prototyping, Kathmandu, Nepal tech startup">
    <meta name="author" content="AI-Solutions Ltd">

    <title><?php echo htmlspecialchars($page_title ?? 'Home'); ?> | AI-Solutions</title>

    <!-- Bootstrap 5.3 CSS CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
          integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
          crossorigin="anonymous">

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/AI-Solutions-Website/css/style.css">
</head>
<body>

<!-- ============================================================
     NAVBAR — Bootstrap 5 Dark Sticky Top
     ============================================================ -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm" id="mainNavbar">
    <div class="container-fluid" style="max-width:1480px; margin:0 auto; padding-left:1rem; padding-right:1rem;">

        <!-- Brand / Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="/AI-Solutions-Website/index.php">
            <img src="/AI-Solutions-Website/images/logo.jpg"
                 alt="AI-Solutions"
                 style="height:34px;width:auto;object-fit:contain;border-radius:6px;"
                 loading="eager">
            <span class="fw-bold fs-5 text-white">AI-Solutions</span>
        </a>

        <!-- Mobile Hamburger Toggle -->
        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMain"
                aria-controls="navbarMain"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-lg-1">

                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page === 'index.php') ? 'active fw-semibold' : ''; ?>"
                       href="/AI-Solutions-Website/index.php">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page === 'about.php') ? 'active fw-semibold' : ''; ?>"
                       href="/AI-Solutions-Website/about.php">
                        About Us
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page === 'services.php') ? 'active fw-semibold' : ''; ?>"
                       href="/AI-Solutions-Website/services.php">
                        Services
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page === 'articles.php') ? 'active fw-semibold' : ''; ?>"
                       href="/AI-Solutions-Website/articles.php">
                        Articles
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page === 'gallery.php') ? 'active fw-semibold' : ''; ?>"
                       href="/AI-Solutions-Website/gallery.php">
                        Gallery
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page === 'events.php') ? 'active fw-semibold' : ''; ?>"
                       href="/AI-Solutions-Website/events.php">
                        Events
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page === 'projects.php') ? 'active fw-semibold' : ''; ?>"
                       href="/AI-Solutions-Website/projects.php">
                        Projects
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page === 'feedback.php') ? 'active fw-semibold' : ''; ?>"
                       href="/AI-Solutions-Website/feedback.php">
                        Feedback
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'contact.php' ? 'active' : '' ?>" 
                    href="/AI-Solutions-Website/contact.php">Contact Us</a>
                </li>

                
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-sm px-3 py-2 fw-semibold"
                    href="/AI-Solutions-Website/admin/login.php"
                    style="background:rgba(255,255,255,0.08); 
                            border:1px solid rgba(255,255,255,0.25); 
                            color:rgba(255,255,255,0.85); 
                            border-radius:8px;
                            letter-spacing:0.3px;
                            transition:all 0.2s;"
                    onmouseover="this.style.background='rgba(192,57,43,0.85)';this.style.borderColor='transparent';this.style.color='#fff';"
                    onmouseout="this.style.background='rgba(255,255,255,0.08)';this.style.borderColor='rgba(255,255,255,0.25)';this.style.color='rgba(255,255,255,0.85)';">
                        <i class="bi bi-lock-fill me-1" style="font-size:0.75rem;"></i>Admin
                    </a>
                </li>

            </ul>
        </div><!-- /.collapse -->

    </div><!-- /.container -->
</nav>
<!-- END NAVBAR -->
