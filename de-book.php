<?php
include 'config/config.php';  // Ensure this path is correct

session_start();

// Define constants
if (!defined('APPURL')) {
    define("APPURL", "http://localhost/bib");
}

if (!defined('IMGURLBOOKS')) {
    define("IMGURLBOOKS", "http://localhost/bib/admin-panel/books-admins/img_book");
}

if (!defined('IMGURLFILES')) {
    define("IMGURLFILES", "http://localhost/bib/admin-panel/books-admins/files");
}

// Initialize variables
$book = null;

// Check if 'id' is set in the URL and sanitize it
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']); // Use intval() to sanitize the ID
    
    // Prepare and execute the SQL query
    try {
        $stmt = $conn->prepare("SELECT * FROM vedette WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $book = $stmt->fetch(PDO::FETCH_OBJ);

        // Check if book data is fetched
        if (!$book) {
            echo "Book not found.";
            exit;
        }
    } catch (PDOException $e) {
        // Log the error message to a file or handle it appropriately
        error_log($e->getMessage(), 3, 'errors.log'); // Log errors to 'errors.log'
        echo "Error fetching book.";
        exit;
    }
} else {
    echo "No book ID specified.";
    exit;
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
    <link rel="stylesheet" href="assets/css/de.css">
    <title>E-Bibliothèque</title>
</head>
<body>
    <!--==================== HEADER ====================-->
    <?php include 'iclaudes/header.php'; ?>

    <!--==================== BOOK DETAILS ====================-->
    <section class="de__book section">
        <div class="de__container container grid">
            <?php if ($book) : ?>
                <div class="book__card">
                    <img src="<?php echo htmlspecialchars(IMGURLBOOKS . '/' . $book->book_img); ?>" alt="image" class="book__img">
                    <div class="context">
                        <h2 class="book__title m-b"><?php echo htmlspecialchars($book->book_title); ?></h2>
                        <h3 class="book__title m-b">Auteur : <span class="tc"><?php echo htmlspecialchars($book->writer); ?></span></h3>
                        <h3 class="book__title m-b">Genre : <span class="tc"><?php echo !empty($book->type) ? htmlspecialchars($book->type) : 'Marketing'; ?></span></h3>
                        <h3 class="book__title m-b">Description</h3>
                        <p class="para m-b"><?php echo htmlspecialchars($book->desc); ?></p>
                        <div class="new__stars m-b">
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-half-fill"></i>
                        </div>
                        <a download="<?php echo htmlspecialchars($book->book_title); ?>" href="<?php echo htmlspecialchars(IMGURLFILES . '/' . $book->file); ?>">
                            <button class="button books__button">télécharger</button>
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <p>Book not found.</p>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'iclaudes/footer.php'; ?>
</body>
</html>
