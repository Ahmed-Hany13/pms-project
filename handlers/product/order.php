<?php
include "../../core/validation.php";
include "../../core/function.php";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = trim($_POST['name']);
    $email = $_POST['email'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $notes = $_POST['notes'];
    $error = validateCheckOut($name, $email, $address, $phone, $notes);
    if (!empty($error)) {
        Set_Session($error, "danger");
        header("Location: ../../checkout.php");
        exit;
    }
    if (orderProduct( $name, $email, $address, $phone,$notes)) {
        Set_Session("Order Received ", "success");
        header("Location: ../../index.php");
        exit;
    }
}
