<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

$host = 'localhost';
$db = 'lostandfound';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed");

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'], $_POST['request_id'])) {
    $requestId = (int)$_POST['request_id'];

    if ($_POST['action'] === 'approve') {
        // for adding a status column later
        $conn->query("UPDATE claim_request SET status='Approved' WHERE Request_ID=$requestId");
        $message = 'Claim approved successfully.';
    } elseif ($_POST['action'] === 'reject') {
        $conn->query("UPDATE claim_request SET status='Rejected' WHERE Request_ID=$requestId");
        $message = 'Claim rejected.';
    }

    //avoid resubmission
    header("Location: admin_dashboard.php?message=" . urlencode($message) . "&approved_id=" . $requestId);
    exit;
}

//  all requests
$sql = "SELECT cr.Request_ID, u.First_Name, u.Last_Name, i.Title
       FROM claim_request cr
       JOIN user u ON cr.User_ID = u.User_ID
       JOIN items i ON cr.Item_ID = i.Item_ID";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<head>
    <title>Admin - Process Claims & Lost Items</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { border: 1px solid #999; padding: 8px; text-align: center; }
        form { display: inline; }
        .btn { padding: 6px 12px; cursor: pointer; }
    </style>
</head>
<body>
<h1>Welcome Admin.</h1>
<?php if (isset($_GET['message'])): ?>
    <script>alert("<?= htmlspecialchars($_GET['message']) ?>");</script>
<?php endif; ?>

<!-- Claim Requests Table-->
<h2 style="text-align:center;">Claim Requests</h2>
<table>
    <tr>
        <th>Request ID</th>
        <th>User</th>
        <th>Item</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['Request_ID'] ?></td>
            <td><?= htmlspecialchars($row['First_Name'] . ' ' . $row['Last_Name']) ?></td>
            <td><?= htmlspecialchars($row['Title']) ?></td>
            <td><?= 'Pending' ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="request_id" value="<?= $row['Request_ID'] ?>">
                    <button type="submit" name="action" value="approve" class="btn" style="background-color:green;color:white;">Approve</button>
                    <button type="submit" name="action" value="reject" class="btn" style="background-color:red;color:white;">Reject</button>
                </form>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<div style="text-align:center; margin-top: 30px;">
    <form action="admin_logout.php" method="POST">
        <button type="submit" class="btn" style="padding: 10px 20px; background-color: #333; color: white; font-size: larger; border: none; cursor: pointer;">Logout</button>
    </form>
</div>

<?php if (isset($_GET['message']) && strpos($_GET['message'], 'approved') !== false && isset($_GET['approved_id'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const approvedRow = document.querySelector('input[name="request_id"][value="<?= (int)$_GET['approved_id'] ?>"]')?.closest('tr');
            if (approvedRow) {
                approvedRow.remove();
            }
        });
    </script>
<?php endif; ?>

</body>
</html>
