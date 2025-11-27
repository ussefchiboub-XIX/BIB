<?php require "../layouts/header.php"; ?>
<?php require "../../config/config.php"; ?>
<?php 

if(!isset($_SESSION['adminname'])) {
    echo "<script> window.location.href='".ADMINURL."/admins/login-admins.php'; </script>";

}

if(isset($_GET['id'])) {

    $id = $_GET['id'];
    $select = $conn->query("SELECT * FROM vedette WHERE id='$id'");
    $select->execute();

    $data = $select->fetch(PDO::FETCH_OBJ);

    unlink("img_book/".$data->book_img);

    $delete = $conn->query("DELETE FROM vedette WHERE id='$id'");
    $delete->execute();

    echo "<script> window.location.href='".ADMINURL."/books-admins/show-books.php'; </script>";

}