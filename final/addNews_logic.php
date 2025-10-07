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

// if(isset($_POST["add_news"])) {

//     // التحقق من جلسة المستخدم
//     if (!isset($_SESSION["authUser"]["id"])) {
//         die("User not logged in.");
//     }

//     $user_id = intval($_SESSION["authUser"]["id"]);
//     $title = trim($_POST["title"]);
//     $category = $_POST["category_id"]; // التاريخ الحالي

//     $details = $_POST["details"]; // التاريخ الحالي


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

//     // إدخال البيانات في قاعدة البيانات
//     $sql = "INSERT INTO news (title, category, cateegory_image,details, user_id) 
//             VALUES ('$title', '$category', '$image_name','$details', $user_id)";

//     $result = $connection->query($sql);
//     if($result) {
//         echo "Category added successfully!";
//         echo "<br><a href='viewnews.php'>View news</a>";
//     } else {
//         echo "Failed: " . $connection->error;
//     }
// }
if(isset($_POST["add_news"])) {

    $user_id = intval($_SESSION["authUser"]["id"]);
    $title = trim($_POST["title"]);
    $category_id = intval($_POST["category_id"]);
    $details = trim($_POST["details"]);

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

   
            $sql = "INSERT INTO news (title, category_id, image, details, user_id) 
        VALUES ('$title', '$category', '$image_name', '$details', $user_id)"
    
    $result = $connection->query($sql);
    if($result){
        header("Location: viewnews.php"); 
        exit;
    } else {
        echo "Failed: " . $connection->error;
    }
}

?>
