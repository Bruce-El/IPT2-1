<?php
session_start();

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #00f2fe, #4facfe);
    margin: 0;
    padding: 0;
}
.container {
    width: 80%;
    margin: 50px auto;
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    text-align: center;
}
h1 {
    color: #333;
}
.logout {
    display: inline-block;
    padding: 10px 20px;
    background: #ff4b5c;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    margin-top: 20px;
}
.logout:hover {
    background: #d43f4a;
}
</style>
</head>
<body>

<div class="container">
    <h1>Welcome, <?php echo $_SESSION['email']; ?>!</h1>
    <p>Your role: <b><?php echo ucfirst($_SESSION['role']); ?></b></p>
    <p>This is your dashboard where you can manage your account and view your activities.</p>
    <a href="logout.php" class="logout">Logout</a>
</div>

</body>
</html>
