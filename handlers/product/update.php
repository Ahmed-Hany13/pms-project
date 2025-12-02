<?php
include "../../core/validation.php";
include "../../core/function.php";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $name = htmlspecialchars($name);
    $description = $_POST['description'];
    $price = $_POST['price'];
    $image = $_FILES['image']['name'] ?? $_POST['current_image'];
    if (!empty($_FILES['image']['name'])) {
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_dir = __DIR__ . "/../../assets";
        move_uploaded_file($image_tmp, $image_dir . "/" . $image);
    }
    $error = validateAddProduct($name,$description,$image);

    if(!empty($error)){
        Set_Session($error , "danger");
        header("Location: ../../index.php");
        exit;
    }
    if (updateProduct($id, $name,$description,$price,$image)){
        Set_Session("successful update " , "success");
        header("Location: ../../index.php");
        exit;
    }
}