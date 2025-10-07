<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add News</title>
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

        /* تصميم الفورم */
        form {
            background: linear-gradient(145deg, #ffffff, #e6e6e6);
            padding: 35px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
            width: 360px;
            text-align: left;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
            font-size: 24px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: 600;
            color: #555;
        }

        input[type="text"],
        select,
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus,
        select:focus,
        textarea:focus,
        input[type="file"]:focus {
            border-color: #74ebd5;
            box-shadow: 0 0 5px rgba(116, 235, 213, 0.5);
            outline: none;
        }

        textarea {
            resize: none;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            margin-top: 25px;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        input[type="submit"]:hover {
            background: linear-gradient(135deg, #ACB6E5, #74ebd5);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <form action="addNews_logic.php" method="post" enctype="multipart/form-data">
        <h2>Add News</h2>

        <label>News Title</label>
        <input type="text" name="title" placeholder="Enter news title" required>

        <label>Category</label>
        <select name="category_id" required>
            <option value="">Select Category</option>
            <option value="1">Political</option>
            <option value="2">Sports</option>
            <option value="3">Culture</option>
            <option value="4">Technology</option>
            <option value="5">Art</option>
        </select>

        <label>News Details</label>
        <textarea name="details" rows="5" placeholder="Enter news details" required></textarea>

        <label>Image of the News</label>
        <input type="file" name="image" accept="image/*" required>

        <input type="submit" name="add_news" value="Add News">
    </form>

</body>
</html>
