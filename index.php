<?php
require "iclaudes/header.php"; 
require "config/config.php"; 

// Initialize search term
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

// Prepare and execute the SQL query with search functionality
try {
    $query = "SELECT * FROM vedette";
    if ($searchTerm) {
        $query .= " WHERE book_title LIKE :searchTerm OR writer LIKE :searchTerm";
    }
    
    $stmt = $conn->prepare($query);
    if ($searchTerm) {
        $searchTerm = "%$searchTerm%";
        $stmt->bindParam(':searchTerm', $searchTerm, PDO::PARAM_STR);
    }
    $stmt->execute();
    $allBooks = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    echo "Error fetching books: " . $e->getMessage();
    exit;
}
?>

<!--==================== MAIN ====================-->
<main class="main">
   <!--==================== HOME ====================-->
   <section class="home section" id="home">
      <div class="home__container container grid">
         <div class="home__data">
            <h1 class="home__title">
               Bienvenue à la <br>
               Bibliothèque Électronique
            </h1>

            <p class="home__description">
               Accédez à une vaste collection de livres numériques et de ressources éducatives. 
               Pour les étudiants, les chercheurs et les passionnés de lecture, 
               plongez dans l’aventure de la connaissance dès aujourd’hui!
            </p>

            <a href="books.php" class="button">Explorez Maintenant</a>
         </div>

         <div class="home__images">
            <div class="home__swiper swiper">
               <div class="swiper-wrapper">
                  <?php foreach ($allBooks as $book) : ?>
                     <article class="home__article swiper-slide">
                        <img src="<?php echo htmlspecialchars(IMGURLBOOKS . '/' . $book->book_img); ?>" alt="image" class="home__img">
                     </article>
                  <?php endforeach; ?>
               </div>
            </div>
         </div>
      </div>
   </section>

   <!--==================== FEATURED ====================-->
   <section class="featured section" id="featured">
      <h2 class="section__title">
         Livres en Vedette
      </h2>

      <div class="featured__container container">
         <div class="featured__swiper swiper">
            <div class="swiper-wrapper">
               <?php foreach($allBooks as $book) : ?>
                  <article class="featured__card swiper-slide">
                     <a href="<?php echo APPURL; ?>/de-book.php?id=<?php echo $book->id; ?>">  
                        <img src="<?php echo IMGURLBOOKS; ?>/<?php echo $book->book_img; ?>" alt="image" class="featured__img">
                     </a>
                     <a href="<?php echo APPURL; ?>/de-book.php?id=<?php echo $book->id; ?>"> 
                        <h2 class="featured__title"><?php echo htmlspecialchars($book->book_title); ?></h2>
                     </a>
                     <div class="featured__prices">
                        <span class="featured__discount"><?php echo htmlspecialchars($book->writer); ?></span>
                     </div>
                     <a download="<?php echo htmlspecialchars($book->book_title); ?>" href="<?php echo IMGURLFILES; ?>/<?php echo $book->file; ?>">
                        <button class="button">télécharger</button>
                     </a>
                     <div class="featured__actions">
                        <a href="<?php echo APPURL; ?>/de-book.php?id=<?php echo $book->id; ?>"> 
                           <button><i class="ri-eye-line"></i></button>
                        </a>
                     </div>
                  </article>
               <?php endforeach; ?>
            </div>

            <div class="swiper-button-prev">
               <i class="ri-arrow-left-s-line"></i>
            </div>

            <div class="swiper-button-next">
               <i class="ri-arrow-right-s-line"></i>
            </div>
         </div>
      </div>
   </section>

   <!--==================== pcpt ====================-->
   <section class="pcpt section" id="pcpt">
      <div class="pcpt__container">
         <img src="assets/img/bg.png" alt="image" class="pcpt__bg">

         <div class="pcpt__data container grid">
            <h2 class="pcpt__title section__title">
               <span>P</span>romotion et <span>C</span>ommercialisation des <span>P</span>roduits de <span>T</span>erroir
            </h2>

            <h3 class="desc">La première promotion au Maroc <span> 2023-2025</span></h3>

               <a href="#" class="button b1">découvrir</a>
            
         </div>
      </div>
   </section>

   <!--==================== NEW BOOKS ====================-->
   <section class="new section" id="livres">
      <h2 class="section__title">
         LIVRES
      </h2>

      <div class="home__images">
         <div class="home__swiper swiper">
            <div class="swiper-wrapper">
            <?php foreach ($allBooks as $book) : ?>
                     <article class="home__article swiper-slide">
                        <img src="<?php echo htmlspecialchars(IMGURLBOOKS . '/' . $book->book_img); ?>" alt="image" class="home__img">
                     </article>
                  <?php endforeach; ?>
            </div>
         </div>
         <a href="books.php" class="button ex">Explorez Maintenant</a>
      </div>
   </section>

   <!--==================== JOIN ====================-->
   <section class="join section" id="istaht">
      <div class="join__container">
         <img src="assets/img/istaht.png" alt="image" class="join__bg">

         <div class="join__data container grid">
            <h2 class="join__title section__title">
               <span>I</span>nstitut <span>S</span>pécialisé de <span>T</span>echnologie <span></span>Appliquée <span>H</span>ôtelière et <span>T</span>ouristique de <span>O</span>uarzazate
            </h2>

            <h3 class="desc">A L'AVANT - <span>GARDE DU TOURISME DURABLE</span></h3>

               <a href="https://istahtouarzazate.ma/fr/accueil/" target="_blank" class="button b1">découvrir</a>
         </div>
      </div>
   </section>
</main>

<?php require "iclaudes/footer.php"; ?>
