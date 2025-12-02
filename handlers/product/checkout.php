<?php

include "../../core/function.php";

if($_SERVER['REQUEST_METHOD'] == "POST"){
    if(isset($_SESSION['auth'])){
        header("location: ../../checkout.php");
        exit;
    }else{
        header("location: ../../login.php");
        exit;
    }
}