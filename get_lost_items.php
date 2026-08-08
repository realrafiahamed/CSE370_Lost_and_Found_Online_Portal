<?php
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "lostandfound";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$query = "
    SELECT i.Item_ID, 
           i.Title,
           i.Description,
           i.Status,
           li.Lost_Date,
           li.User_ID,
           li.submitted_by_user_id
    FROM lost_items li
    JOIN items i ON li.Item_ID = i.Item_ID
";

$result = $conn->query($query);
$lost_items = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $lost_items[] = [
            'Item_ID' => $row['Item_ID'],
            'Title' => $row['Title'],
            'Description' => $row['Description'],
            'Status' => $row['Status'],
            'Lost_Date' => $row['Lost_Date'],
            'User_ID' => $row['User_ID'],
            'submitted_by_user_id' => $row['submitted_by_user_id']
        ];
    }
}

$conn->close();

header('Content-Type: application/json');
echo json_encode($lost_items);
?>
