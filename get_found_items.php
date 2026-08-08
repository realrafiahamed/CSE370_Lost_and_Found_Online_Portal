<?php
$host = 'localhost';
$db = 'lostandfound';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode([]));
}

$sql = "SELECT 
            fi.Photo, 
            i.Item_ID,
            i.Title, 
            i.Description,
            i.Location,
            i.Status,
            u.User_ID as Posted_By_User_ID
        FROM found_items fi
        JOIN items i ON fi.Item_ID = i.Item_ID
        JOIN user u ON fi.Posted_By_User_ID = u.User_ID
        ORDER BY i.Report_Time DESC";

$result = $conn->query($sql);
$items = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}
header('Content-Type: application/json');
echo json_encode($items);

$conn->close();
?>
