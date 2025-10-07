<?php
// session_start();
// $name = $_SESSION["authUser"]["name"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        /* خلفية الصفحة مع تدرج ألوان */
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
        }

        /* صندوق المحتوى المركزي */
        .dashboard-container {
            background: linear-gradient(145deg, #ffffff, #e6e6e6);
            padding: 40px 50px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
            text-align: center;
            width: 350px;
        }

        h1 {
            margin-bottom: 30px;
            color: #333;
        }

        a {
            display: block;
            text-decoration: none;
            color: white;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            padding: 12px 0;
            margin: 10px 0;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        a:hover {
            background: linear-gradient(135deg, #ACB6E5, #74ebd5);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <!-- <h1>Dashboard <?php echo $name?> page</h1> -->
        <h1>Dashboard Page</h1>

        <a href="addCategory_ui.php">Add Category</a>
        <a href="viewcategory.php">View Categories</a>
        <a href="addNews_ui.php">Add News</a>
                <a href="viewnews.php">Display All News</a>

    </div>

</body>
</html>
