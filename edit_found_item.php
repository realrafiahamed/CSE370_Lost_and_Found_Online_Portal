<?php
$item_id = isset($_GET['item_id']) ? $_GET['item_id'] : null;

if ($item_id) {
    $host = 'localhost';
    $db = 'lostandfound';
    $user = 'root';
    $pass = '';
    $conn = new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT i.Title, i.Description, i.Status, fi.Photo
            FROM found_items fi
            JOIN items i ON fi.Item_ID = i.Item_ID
            WHERE fi.Item_ID = $item_id";
    $result = $conn->query($sql);
    $item = $result->fetch_assoc();

    if (!$item) {
        die("Item not found.");
    }

    $conn->close();
} else {
    die("Item ID is missing.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            padding: 40px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        form {
            max-width: 500px;
            margin: 30px auto;
            background-color: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input[type="text"],
        textarea,
        select,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button[type="submit"] {
            margin-top: 20px;
            padding: 12px;
            width: 100%;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<h1>Edit Found Item</h1>

<form action="update_found_item.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">

    <label for="title">Title:</label>
    <input type="text" name="title" id="title" value="<?php echo $item['Title']; ?>" required>

    <label for="description">Description:</label>
    <textarea name="description" id="description" required><?php echo $item['Description']; ?></textarea>

    <label for="status">Status:</label>
    <select name="status" id="status" required>
        <option value="Found" <?php if ($item['Status'] == 'Found') echo 'selected'; ?>>Found</option>
        <option value="Submitted To Lost & Found" <?php if ($item['Status'] == 'Submitted to Lost & Found') echo 'selected'; ?>>Submitted To Lost & Found</option>
    </select>

    <label for="photo">Upload New Photo (Optional):</label>
    <input type="file" name="photo" id="photo">

    <button type="submit">Update Item</button>
</form>

</body>
</html>
