<!-- 
// include "connectionOnDatabase.php";
// if($connection->error == false);
//         if(isset($_POST["add_category"])){
//             $name_cate = $_POST["name_cate"];
//                         $add_Data = $_POST["addDate"];
//                          $add_image = $_POST["image"];


                                   

                    // echo $name_cate ." , ".$add_Data .",".$add_image;

                    // $sql="INSERT INTO categories (category_name , created_at , cateegory_image) VALUES ('$name_cate','$add_Data','$add_image')";
                    // $result = $connection->query($sql);
                    // if($result == true){
                    //     echo "DONE";
                    // }else{
                    //     echo "Faile";
                    // }
//         }
// 
<?php
session_start();
include "connectionOnDatabase.php"; 

if($connection->error) {
    die("Database connection error: " . $connection->error);
}

if(isset($_POST["add_category"])) {

    if (!isset($_SESSION["authUser"]["id"])) {
        die("User not logged in.");
    }

    $user_id = intval($_SESSION["authUser"]["id"]);
    $category_name = trim($_POST["name_cate"]);
    $created_at = date("Y-m-d H:i:s"); 

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_dir = "uploads/";
        $target_file = $target_dir . $image_name;

        if(!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            die("Failed to upload image.");
        }
    } else {
        $image_name = null; 
    }

    $sql = "INSERT INTO categories (category_name, created_at, cateegory_image, user_id) 
            VALUES ('$category_name', '$created_at', '$image_name', $user_id)";

    $result = $connection->query($sql);
    if($result) {
        echo "Category added successfully!";
        echo "<br><a href='viewCategories.php'>View Categories</a>";
    } else {
        echo "Failed: " . $connection->error;
    }
}
?>
