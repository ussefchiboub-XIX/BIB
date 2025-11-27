<?php
// Ensure this file does not start a session again if one is already active
// Check if session is already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define constants only if they are not already defined
if (!defined('APPURL')) {
    define("APPURL", "http://localhost/bib");
}

if (!defined('IMGURLBOOKS')) {
    define("IMGURLBOOKS", "http://localhost/bib/admin-panel/books-admins/img_book");
}

if (!defined('IMGURLFILES')) {
    define("IMGURLFILES", "http://localhost/bib/admin-panel/books-admins/files");
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--=============== FAVICON ===============-->
    <link rel="shortcut icon" href="assets/img/favicon.png" type="image/x-icon">

    <!--=============== REMIXICONS ===============-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/3.5.0/remixicon.css">

    <!--=============== SWIPER CSS ===============-->
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">

    <!--=============== CSS ===============-->
    <link rel="stylesheet" href="assets/css/styles.css">

    <title>E-Bibliothèque</title>
</head>
<body>
    <!--==================== HEADER ====================-->
    <header class="header" id="header">
    <nav class="nav container">
            <a href="index.php" class="nav__logo">
            <i class="ri-book-3-line"></i> E-Bibliothèque
            </a>

            <div class="nav__menu">
            <ul class="nav__list">
                <li class="nav__item">
                    <a href="#home" class="nav__link active-link">
                        <i class="ri-home-4-line"></i>
                        <span>ACCUEIL</span>
                    </a>
                </li>

                <li class="nav__item">
                    <a href="#featured" class="nav__link">
                        <i class="ri-book-3-line"></i>
                        <span>En Vedette</span>
                    </a>
                </li>

                <li class="nav__item">
                    <a href="#pcpt" class="nav__link">
                        <i class="ri-price-tag-3-line"></i>
                        <span>PCPT</span>
                    </a>
                </li>

                <li class="nav__item">
                    <a href="#livres" class="nav__link">
                        <i class="ri-bookmark-3-line"></i>
                        <span>LIVRES</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="#istaht" class="nav__link">
                        <i class="ri-message-3-line"></i>
                        <span>ISTAHT</span>
                    </a>
                </li>
            
            </ul>
            </div>

            <div class="nav__actions">
            <!-- search button -->
            <i class="ri-search-line search-button" id="search-button"></i>

            <!-- theme button -->
            <i class="ri-moon-line change=theme" id="theme-button"></i>
            </div>
        </nav>
    </header>

    <!--==================== SEARCH ====================-->
    <div class="search" id="search-content">
    <form action="books.php" method="get" class="search__form">
        <i class="ri-search-line search__icon"></i>
        <input type="search" name="search" placeholder="Rechercher des livres..." class="search__input" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
    </form>
    <i class="ri-close-line search__close" id="search-close"></i>
</div>
