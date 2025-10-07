<?php
session_start();
include "connectionOnDatabase.php";

$sql = "SELECT n.id, n.title, n.details, n.image, c.category_name 
        FROM news n
        LEFT JOIN categories c ON n.category_id = c.id
        WHERE n.deleted = 0
        ORDER BY n.id DESC"; 

$result = $connection->query($sql);

if (!$result) {
    die("Query failed: " . $connection->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All News</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1000px;
            margin: 50px auto;
            background: linear-gradient(145deg, #ffffff, #e6e6e6);
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            text-align: center;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
        }

        th {
            background: #74ebd5;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        img {
            max-width: 100px;
            border-radius: 5px;
        }

        a.button-link {
            text-decoration: none;
            color: white;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            padding: 8px 12px;
            border-radius: 8px;
            margin: 0 5px;
            display: inline-block;
            transition: all 0.3s ease;
            font-weight: bold;
        }

        a.button-link:hover {
            background: linear-gradient(135deg, #ACB6E5, #74ebd5);
            transform: translateY(-2px);
        }

        .add-btn {
            display: block;
            width: max-content;
            margin: 20px auto 0;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>All News</h2>
    <table>
        <tr>
            <th>News Title</th>
            <th>Category</th>
            <th>News Details</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
        <?php 
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["title"]); ?></td>
                    <td><?php echo htmlspecialchars($row["category_name"] ?? "No Category"); ?></td>
                    <td><?php echo htmlspecialchars($row["details"]); ?></td>
                    <td>
                        <?php 
                        if (!empty($row["image"])) {
                            echo "<img src='uploads/" . htmlspecialchars($row["image"]) . "'>";
                        } else {
                            echo "No Image";
                        }
                        ?>
                    </td>
                    <td>
                        <a class="button-link" href="deleteNews.php?id=<?php echo $row["id"]; ?>">Delete News</a>
                    </td>
                </tr>
        <?php 
            }
        } else {
            echo "<tr><td colspan='5'>No news found.</td></tr>";
        }
        ?>
    </table>
    <a class="button-link add-btn" href="addNews_ui.php">Add New News</a>
</div>

</body>
</html>
