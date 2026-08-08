<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['email'])) {
    header("Location: login_form.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePage</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="Homepage.css">
</head>
<body>
<nav class="navbar">
    <div class="navbar-container">
        <div class="logo">
            <img src="new_logo.png" alt="Lost & Found Logo">
        </div>
        <ul class="nav-links">
            <li><a href="homepage.php">Home</a></li>
            <li><a href="#found">Found Items</a></li>
            <li><a href="post_found_items.html">Post an Item</a></li>
            <li><a href="Contact.html">Contact Us</a></li>
            <li class="profile-dropdown">
                <a href="#" class="cta-button profile-button">Profile</a>
                <ul class="dropdown-menu">
                    <li><a href="edit_profile.html">Edit Profile</a></li>
                    <li><a href="change_pass.html">Change Password</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>

<header class="hero">
    <div class="hero-content">
        <h1>Welcome to the Lost & Found Portal</h1>
        <p>Your place to report and find lost items. Reconnect with the lost items that matter most.</p>
        <a href="report_lost_item.html" class="cta-button">Click to Report Your Lost Item</a>
    </div>
</header>

<section class="found-items" id="found">
    <h1 class="section-title">Found Items</h1>
    <div class="cards-container" id="cards-container"></div>
</section>

<div style="height: 20px;"></div>

<section class="lost-items" id="lost">
    <h1 class="section-title" style="text-align: center;">Reported Lost Items</h1>
    <div class="cards-container" id="lost-cards-container"></div>
</section>

<script>
    const currentUserId = <?php echo $_SESSION['user_id']; ?>;

    fetch('get_lost_items.php')
        .then(res => res.json())
        .then(data => {
            console.log(data);
            const container = document.getElementById('lost-cards-container');
            container.innerHTML = '';

            if (!data.length) {
                container.innerHTML = `<p style="text-align:center;">No lost items reported yet.</p>`;
                return;
            }

            data.forEach(item => {
                const status = item.Status || 'Lost';
                let actionButtons = '';
                if (currentUserId == item.User_ID) {
                    actionButtons = `
                        <form action="delete_lost_item.php" method="POST" style="display:inline;">
                            <input type="hidden" name="item_id" value="${item.Item_ID}">
                            <button type="submit" class="delete-button" onclick="return confirm('Are you sure you want to delete this lost item?');">Delete</button>
                        </form>
                    `;
                } else {
                    if (item.submitted_by_user_id) {
                        actionButtons = `<button class="submitted-to-desk-button" disabled>Already Submitted</button>`;
                    } else {
                        actionButtons = `
            <form action="submitted_user.php" method="POST" style="display:inline;">
                <input type="hidden" name="item_id" value="${item.Item_ID}">
                <input type="hidden" name="submitted_by_user_id" value="${currentUserId}">
                <button type="submit" class="submitted-to-desk-button" onclick="return confirm('Submit to desk? This cannot be undone.')">Submitted to Desk</button>
            </form>
                   `;
                    }
                }

                container.innerHTML += `
                    <div class="item-card">
                        <h3>${item.Title}</h3>
                        <p>${item.Description}</p>
                        <p><strong>Lost Date:</strong> ${item.Lost_Date}</p>
                        <p class="status">Status: ${item.Status || 'Lost'}</p>
                        ${actionButtons}
                    </div>`;
            });
        })
        .catch(err => {
            console.error("Lost items fetch error:", err);
            const container = document.getElementById('lost-cards-container');
            container.innerHTML = `
        <div class="item-card">
          <h3>Sample Lost ID Card</h3>
          <p>Lost near the IT department. <br>Name: Rafi Ahamed.</p>
          <p class="status">Status: Unclaimed</p>
          <button class="submitted-to-desk-button">Submitted to Desk</button>
        </div>`;
        });

    fetch('get_found_items.php')
.then(res => res.json())
.then(data => {
console.log(data);
const container = document.getElementById('cards-container');
container.innerHTML = '';

if (!data.length){
    container.innerHTML = `<p style="text-align:center;">No lost items reported yet.</p>`;
    return;
}

data.forEach(item => {
    console.log("Photo field value:", item.Photo);
    const imagePath = `uploads/${item.Photo}`;
    console.log("Image path:", item.Photo);
    console.log("Full Image URL:", imagePath);

    let buttonText = '';
    let buttonDisabled = '';

    if (item.Status === 'Claimed') {
buttonText = 'Already Claimed';
buttonDisabled = 'disabled';
} else if (item.Status === 'Pending') {
buttonText = 'Pending Approval';
buttonDisabled = 'disabled';
} else {
buttonText = 'Claim';
}

let actionButtons = '';

if (currentUserId == item.Posted_By_User_ID) {
actionButtons = `
<button class="edit-button" onclick="location.href='edit_found_item.php?item_id=${item.Item_ID}'">Edit</button>
<form action="delete_item.php" method="POST" style="display: inline;">
    <input type="hidden" name="item_id" value="${item.Item_ID}">
    <button type="submit" class="delete-button" onclick="return confirm('Are you sure you want to delete this item?');">Delete</button>
</form>
`;

} else {
actionButtons = `
<form action="claim_item.php" method="POST" style="display: inline;">
    <input type="hidden" name="item_id" value="${item.Item_ID}">
    <button class="claim-button" ${buttonDisabled}>${buttonText}</button>
</form>
`;
}

container.innerHTML += `
<div class="item-card">
    <img src="${imagePath}" alt="${item.Title}">
    <h3>${item.Title}</h3>
    <p><strong>Description:</strong> ${item.Description}</p>
    <p><strong>Location:</strong> ${item.Location}</p>
    <p class="status">Status: ${item.Status}</p>
    ${actionButtons}
</div>`;
});
})
.catch(err => {
console.error("Fetch error:", err);
const container = document.getElementById('cards-container');
container.innerHTML = `
<div class="item-card">
    <h3>Error loading items</h3>
    <p>Please try again later.</p>
</div>`;
});

let claimedItemIDs = [];
fetch('get_user_claims.php')
.then(res => res.json())
.then(claimedIDs => {
claimedItemIDs = claimedIDs;

return fetch('get_found_items.php');
})
.then(res => res.json())
.then(data => {
const container = document.getElementById('cards-container');
container.innerHTML = '';

data.forEach(item => {
const imagePath = `uploads/${item.Photo}`;
let buttonText = '';
let buttonDisabled = false;
let showClaimedMsg = false;

if (item.Status === 'Claimed') {
buttonText = 'Already Claimed';
buttonDisabled = true;
}

if (claimedItemIDs.includes(parseInt(item.Item_ID))) {
if (item.Status !== 'Claimed') {
buttonText = 'Pending Approval';
}

buttonDisabled = true;
showClaimedMsg = true;
} else {
buttonText = 'Claim';
buttonDisabled = false;
}


let actionButtons = '';
if (currentUserId == item.Posted_By_User_ID) {

actionButtons = `
<button class="edit-button" onclick="location.href='edit_found_item.php?item_id=${item.Item_ID}'">Edit</button>
<form action="delete_item.php" method="POST" style="display: inline;">
    <input type="hidden" name="item_id" value="${item.Item_ID}">
    <button type="submit" class="delete-button" onclick="return confirm('Are you sure you want to delete this item?');">Delete</button>
</form>`;
}
else {
actionButtons = `
<form action="claim_item.php" method="POST" style="display: inline;" onsubmit="return confirm('Do you really want to claim this item? This cannot be undone.');">
    <input type="hidden" name="item_id" value="${item.Item_ID}">
    <button class="claim-button" ${buttonDisabled ? 'disabled' : ''}>${buttonText}</button>
</form>`;
}

container.innerHTML += `
<div class="item-card">
    <img src="${imagePath}" alt="${item.Title}">
    <h3>${item.Title}</h3>
    <p><strong>Description:</strong> ${item.Description}</p>
    <p><strong>Location:</strong> ${item.Location}</p>
    <p class="status">Status: ${item.Status}</p>
    ${showClaimedMsg ? '<p style="color: green; font-weight: bold;">This Item has Been Claimed </p>' : ''}
    ${actionButtons}
</div>`;
});
});

function handleDeskSubmit(button) {
const confirmSubmit = confirm("Did you submit the item in Lost and Found? This cannot be undone.");
if (confirmSubmit) {
button.disabled = true;
button.textContent = "Submitted";
}
}

</script>
</body>
</html>
