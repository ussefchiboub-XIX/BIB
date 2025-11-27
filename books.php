<?php
include 'config/config.php';  // Ensure this path is correct

session_start();
define("APPURL", "http://localhost/bib");
define("IMGURLBOOKS", "http://localhost/bib/admin-panel/books-admins/img_book");
define("IMGURLFILES", "http://localhost/bib/admin-panel/books-admins/files");

// Initialize search term
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';

// Prepare and execute the SQL query with search functionality
try {
    $query = "SELECT * FROM vedette";
    if ($searchTerm) {
        $query .= " WHERE book_title LIKE :searchTerm OR writer LIKE :searchTerm";
    }
    
    $stmt = $conn->prepare($query);
    if ($searchTerm) {
        $searchTerm = "$searchTerm";  // Use wildcards for partial matching
        $stmt->bindParam(':searchTerm', $searchTerm, PDO::PARAM_STR);
    }
    $stmt->execute();
    $books = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    // Log the error message to a file or handle it appropriately
    error_log($e->getMessage(), 3, 'errors.log'); // Log errors to 'errors.log'
    echo "Error fetching books.";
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
    <link rel="stylesheet" href="assets/css/books.css">
    <title>E-Bibliothèque</title>
</head>
<body>
    <!--==================== HEADER ====================-->
    <?php include 'iclaudes/header.php'; ?>

    <!--==================== SEARCH ====================-->
    <div class="search" id="search-content">
        <form action="books.php" method="get" class="search__form">
            <i class="ri-search-line search__icon"></i>
            <input type="search" name="search" placeholder="Qu'est-ce que vous cherchez?" class="search__input" value="<?php echo htmlspecialchars($searchTerm); ?>">
        </form>
        <i class="ri-close-line search__close" id="search-close"></i>
    </div>

    <!--==================== BOOKS ====================-->
    <section class="books section">
        <div class="books__container container grid">
            <?php if (count($books) > 0) : ?>
                <?php foreach($books as $book) : ?>
                    <div class="book__card">
                        <a href="de-book.php?id=<?php echo htmlspecialchars($book->id); ?>">
                            <img src="<?php echo htmlspecialchars(IMGURLBOOKS . '/' . $book->book_img); ?>" alt="image" class="book__img">
                        </a>
                        <div class="data__books">
                            <a href="de-book.php?id=<?php echo htmlspecialchars($book->id); ?>">
                                <h2 class="book__title"><?php echo htmlspecialchars($book->book_title); ?></h2>
                            </a>
                            <a href="de-book.php?id=<?php echo htmlspecialchars($book->id); ?>">
                                <span class="auteur"><?php echo htmlspecialchars($book->writer); ?></span>
                            </a>
                            <div class="new__stars">
                                <i class="ri-star-fill"></i>
                                <i class="ri-star-fill"></i>
                                <i class="ri-star-fill"></i>
                                <i class="ri-star-fill"></i>
                                <i class="ri-star-half-fill"></i>
                            </div>
                            <a download="<?php echo htmlspecialchars($book->book_title); ?>" href="<?php echo htmlspecialchars(IMGURLFILES . '/' . $book->file); ?>">
                                <button class="button books__button">Télécharger</button>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Aucun livre trouvé pour "<?php echo htmlspecialchars($searchTerm); ?>"  <br>
                <a href="books.php" class="button sr">Explorez Maintenant</a></p>
                
            <?php endif; ?>
        </div>
    </section>

    <!--==================== FOOTER ====================-->
    <?php include "iclaudes/footer.php"; ?>
</body>
</html>
