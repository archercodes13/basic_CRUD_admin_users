<?php
    require "db.php";
    require "functions.php";
    require "header.php";

    $id = $_GET["id"];
    
deleteUser($sql, $id);
header("location:index.php");
exit;

?>