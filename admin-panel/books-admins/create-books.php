<?php 
require "../layouts/header.php"; 
require "../../config/config.php"; 

if (!isset($_SESSION['adminname'])) {
    echo "<script>window.location.href='" . ADMINURL . "/admins/login-admins.php';</script>";
    exit;
}

if (isset($_POST['submit'])) {
    if (empty($_POST['book_title']) || empty($_POST['desc']) || empty($_POST['writer'])) {
        echo "<script>alert('One or more inputs are empty');</script>";
    } else {
        $desc = $_POST['desc'];
        $book_title = $_POST['book_title'];
        $writer = $_POST['writer'];
        $type = $_POST['type'];
        $book_img = $_FILES['book_img']['name'];
        $file = $_FILES['file']['name'];
        
        $img_dir = "img_book/" . basename($book_img);
        $file_dir = "files/" . basename($file); 

    
        if (move_uploaded_file($_FILES['book_img']['tmp_name'], $img_dir) && move_uploaded_file($_FILES['file']['tmp_name'], $file_dir)) {
            $insert = $conn->prepare("INSERT INTO vedette(`desc`, `book_img`, `book_title`, `type`, `writer`, `file`) VALUES(:desc, :book_img, :book_title, :type, :writer, :file)");
            $insert->execute([
                ":desc" => $desc,
                ":book_img" => $book_img,
                ":book_title" => $book_title,
                ":type" => $type,
                ":writer" => $writer,
                ":file" => $file,
            ]);

            echo "<script>window.location.href='" . ADMINURL . "/books-admins/show-books.php';</script>";
        } else {
            echo "<script>alert('Failed to upload files');</script>";
        }
    }
}
?>

<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-5 d-inline">Create Books</h5>
                <form method="POST" action="create-books.php" enctype="multipart/form-data">
                    <!-- Description input -->
                    <div class="form-group">
                        <label for="exampleFormControlTextarea1">Description</label>
                        <textarea name="desc" placeholder="desc" class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                    </div>

                    <!-- Book Image input -->
                    <div class="form-outline mb-4 mt-4">
                        <label>Image</label>
                        <input type="file" name="book_img" id="form2Example1" class="form-control" placeholder="book_img" />
                    </div>

                    <!-- Title input -->
                    <div class="form-outline mb-4 mt-4">
                        <label>Title</label>
                        <input type="text" name="book_title" id="form2Example1" class="form-control" placeholder="title" />
                    </div>

                    <div class="form-outline mb-4 mt-4">
                        <label>genre</label>
                        <input type="text" name="type" id="form2Example1" class="form-control" placeholder="genre" />
                    </div>

                    <!-- Writer input -->
                    <div class="form-outline mb-4 mt-4">
                        <label>Writer</label>
                        <input type="text" name="writer" id="form2Example1" class="form-control" placeholder="writer" />
                    </div>

                    <!-- File input -->
                    <div class="form-outline mb-4 mt-4">
                        <label>File</label>
                        <input type="file" name="file" id="form2Example1" class="form-control" placeholder="file" />
                    </div>

                    <!-- Submit button -->
                    <button type="submit" name="submit" class="btn btn-primary mb-4 text-center">Create</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require "../layouts/footer.php"; ?>
