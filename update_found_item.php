<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_id = $_POST['item_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $photo = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo = 'uploads/' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
    }

    $conn = new mysqli('localhost', 'root', '', 'lostandfound');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    //  updating for 'items'
    if ($stmt = $conn->prepare("UPDATE items SET Title = ?, Description = ?, Status = ? WHERE Item_ID = ?")) {
        $stmt->bind_param("sssi", $title, $description, $status, $item_id);

        if ($stmt->execute()) {
            $stmt->close();

            // If photo was uploaded, update 'found_items' table
            if ($photo) {
                if ($stmt2 = $conn->prepare("UPDATE found_items SET Photo = ? WHERE Item_ID = ?")) {
                    $stmt2->bind_param("si", $photo, $item_id);
                    $stmt2->execute();
                    $stmt2->close();
                } else {
                    echo "Photo update failed: " . $conn->error;
                }
            }

            echo "<script>
                    alert('Reported Found Item Updated Successfully');
                    window.location.href = 'homepage.php';
                  </script>";
        } else {
            echo "Error executing item update: " . $stmt->error;
            $stmt->close();
        }
    } else {
        echo "Prepare failed: " . $conn->error;
    }

    $conn->close();
}
?>

