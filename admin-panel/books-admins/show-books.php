<?php require "../layouts/header.php"; ?>
<?php require "../../config/config.php"; ?>
<?php 

if(!isset($_SESSION['adminname'])) {
  echo "<script> window.location.href='".ADMINURL."/admins/login-admins.php'; </script>";

}

$books = $conn->query("SELECT * FROM vedette");
$books->execute();

$allBooks = $books->fetchAll(PDO::FETCH_OBJ);




?>
          <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-4 d-inline">Books</h5>
              <a  href="<?php echo ADMINURL; ?>/books-admins/create-books.php" class="btn btn-primary mb-4 text-center float-right">Create Books</a>
            
              <table class="table">
                <thead>
                  <tr>
                    <th scope="col">id</th>
                    <th scope="col">book</th>
                    <th scope="col">writer</th>
                    <th scope="col">type</th>
                    <th scope="col">desc</th>
                    <th scope="col">delete</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($allBooks as $book) : ?>
                  <tr>
                    <th scope="row"><?php echo $book->id; ?></th>
                    <td><?php echo $book->book_title; ?></td>
                    <td><?php echo $book->writer; ?></td>
                    
                    <td><?php echo $book->type; ?></td>
                    <td><?php echo $book->desc; ?></td>
                  
                    <td><a href="<?php echo ADMINURL; ?>/books-admins/delete-books.php?id=<?php echo $book->id; ?>" class="btn btn-danger  text-center ">delete</a></td>
                  </tr>
<?php endforeach; ?>
                </tbody>
              </table> 
            </div>
          </div>
        </div>
      </div>



      <?php require "../layouts/footer.php"; ?>