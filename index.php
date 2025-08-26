<?php
// Hardcode data
$user_name = "XIApee";
$email = "xia@example.com";
$phone = "0123456789";
$address = "d1"; // 默认地址
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- 顶部标题 -->
<header class="topbar">
    <h1>XIApee</h1>
</header>

<div class="container">

    <!-- Sidebar 左边 -->
    <div class="sidebar">
        <div class="profile">
            <div class="pic" id="profile-pic">pic</div>
            <h2 id="sidebar-username"><?php echo $user_name; ?></h2>
            <p id="sidebar-email"><?php echo $email; ?></p>
            <p id="sidebar-phone"><?php echo $phone; ?></p>
        </div>

        <!-- Navigation -->
        <nav>
            <ul>
                <li><a href="#account">Account</a></li>
                <li><a href="#address">Address</a></li>
                <li><a href="#payment">Payment</a></li>
            </ul>
        </nav>

        <button class="logout">Log Out</button>
    </div>

    <!-- Main Content 中间 -->
    <div class="main-content">

        <!-- Account Section -->
        <section id="account" class="card">
            <h2>Account</h2>
            <form id="account-form">
                <label>Name:</label>
                <input type="text" id="input-name" value="<?php echo $user_name; ?>"><br>

                <label>Email:</label>
                <input type="email" id="input-email" value="<?php echo $email; ?>"><br>

                <label>Phone:</label>
                <input type="text" id="input-phone" value="<?php echo $phone; ?>"><br>
            </form>
        </section>

        <!-- Address Section -->
        <section id="address" class="card">
            <h2>Address</h2>
            <form>
                <label>Select Address:</label>
                <select id="address-select">
                    <option>d1</option>
                    <option>d2</option>
                    <option>d3</option>
                    <option>d4</option>
                    <option>d5</option>
                    <option>d6</option>
                    <option>ly1</option>
                    <option>ly2</option>
                    <option>ly3</option>
                    <option>ly5</option>
                    <option>ly6</option>
                    <option>ly7</option>
                    <option>ly8</option>
                    <option>ly9</option>
                    <option>b1</option>
                    <option>a1</option>
                    <option>a2</option>
                    <option>a3</option>
                    <option>a4</option>
                    <option>a5</option>
                </select>
            </form>
        </section>

        <!-- Payment Section -->
        <section id="payment" class="card">
            <h2>Payment (XIApay)</h2>
            <div class="payment-options">
                <button>RM10</button>
                <button>RM50</button>
                <button>RM100</button>
                <button>Top Up</button>
            </div>
        </section>

        <button class="save" id="save-btn">Save</button>
    </div>

    <!-- Order History 右边 -->
    <div class="order-history">
        <h2>Order History</h2>
        <div class="history-card">
            <p><strong>April 1, 2024</strong> — <span class="order-id">#1246</span></p>
        </div>
        <div class="history-card">
            <p><strong>May 5, 2024</strong> — <span class="order-id">#1789</span></p>
        </div>
        <div class="history-card">
            <p><strong>March 6, 2024</strong> — <span class="order-id">#1938</span></p>
        </div>
    </div>

</div>

<!-- JavaScript 用来同步更新 sidebar -->
<script>
document.getElementById("save-btn").addEventListener("click", function() {
    // 获取输入框值
    let newName = document.getElementById("input-name").value;
    let newEmail = document.getElementById("input-email").value;
    let newPhone = document.getElementById("input-phone").value;

    // 更新 sidebar
    document.getElementById("sidebar-username").innerText = newName;
    document.getElementById("sidebar-email").innerText = newEmail;
    document.getElementById("sidebar-phone").innerText = newPhone;

    alert("Profile updated!");
});
</script>

</body>
</html>


