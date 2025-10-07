<?php
// session_start();
// include "connectionOnDatabase.php"; 

// if($connection->error) {
//     die("Database connection error: " . $connection->error);
// }

// if(isset($_POST["update_category"])) {
//     $id=$_POST["update_id"];

//     // التحقق من جلسة المستخدم
//     if (!isset($_SESSION["authUser"]["id"])) {
//         die("User not logged in.");
//     }

//     $user_id = intval($_SESSION["authUser"]["id"]);
//     $category_name = trim($_POST["new_name_cate"]);
//     $created_at = date("Y-m-d H:i:s"); // التاريخ الحالي

//     // رفع الصورة
//     if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
//         $image_name = time() . "_" . basename($_FILES["image"]["name"]);
//         $target_dir = "uploads/";
//         $target_file = $target_dir . $image_name;

//         if(!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
//             die("Failed to upload image.");
//         }
//     } else {
//         $image_name = null; // إذا لم يتم رفع صورة
//     }

//     $sql = "UPDAT categories SET name='$category_name' , data='$created_at' , image='$cateegory_image' WHERE id=$id";
  

//     $result = $connection->query($sql);
//     if($result) {
//         echo "Category added successfully!";
//         echo "<br><a href='viewCategories.php'>View Categories</a>";
//     } else {
//         echo "Failed: " . $connection->error;
//     }
// }





// include "connectionOnDatabase.php"; 

// if($connection->error==false){
//         if(isset($_POST["update_category"])){
//             $id = $_POST["update_id"];
//             $cate_name = $_POST["name_cate"];
//             $cate_num = $_POST["add_num"];  
//             $cate_image = $_POST["image"];


//             $sql= "UPDATE categories SET category_name='$cate_name' , created_at=$cate_num , cateegory_image='$cate_image' WHERE id =$id";

//             $result = $connection->query($sql);

//             if($result==true){
//                 header("Location:viewcategory.php?updated=true");
//             }else{
//             echo "Faile";

//             }

//         }}

include "connectionOnDatabase.php"; 

if ($connection->error) {
    die("Database connection error: " . $connection->error);
}

if (isset($_POST["update_category"])) {
    $id = intval($_POST["update_id"]);
    $cate_name = trim($_POST["name_cate"]);
    $created_at = date("Y-m-d H:i:s"); 

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $cate_image = time() . "_" . basename($_FILES["image"]["name"]);
        $target_dir = "uploads/";
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $cate_image);
    } else {
        $cate_image = $_POST["old_image"];
    }

    $sql = "UPDATE categories 
            SET category_name='$cate_name', 
                created_at='$created_at', 
                cateegory_image='$cate_image' 
            WHERE id=$id";

    $result = $connection->query($sql);

    if ($result) {
        header("Location: viewcategory.php?updated=true");
        exit;
    } else {
        echo "Failed: " . $connection->error;
    }
}
?>