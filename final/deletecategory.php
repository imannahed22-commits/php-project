<?php
include "connectionOnDatabase.php";

if($_GET["id"]){
    $id=$_GET["id"];
    echo $id;
    $sql = "DELETE FROM categories WHERE id =$id";
    $result = $connection->query($sql);
    if($result == true){
        header("Location:viewcategory.php?deleted=true");
    }
}

?>