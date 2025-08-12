<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}


$result = $conn->query("SELECT id, email, role FROM users ORDER BY id ASC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #4facfe, #00f2fe);
    margin: 0;
    padding: 0;
}
.container {
    width: 90%;
    margin: 30px auto;
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
h1 {
    text-align: center;
    color: #333;
}
.logout {
    display: inline-block;
    padding: 10px 20px;
    background: #ff4b5c;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    float: right;
}
.logout:hover {
    background: #d43f4a;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}
th {
    background: #4facfe;
    color: white;
}
tr:hover {
    background: #f1f1f1;
}
</style>
</head>
<body>

<div class="container">
    <a href="logout.php" class="logout">Logout</a>
    <h1>Welcome, Admin <?php echo $_SESSION['email']; ?></h1>
    <h2>Registered Users</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo ucfirst($row['role']); ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
