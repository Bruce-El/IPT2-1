<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password']; // no hash
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $password, $role);

    if ($stmt->execute()) {
        echo "<div class='message success'>Registration successful! <a href='login.php'>Login here</a></div>";
    } else {
        echo "<div class='message error'>Error: " . $stmt->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
 <style> 
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #4facfe, #00f2fe);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
.card {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    width: 320px;
    text-align: center;
}
h2 {
    margin-bottom: 20px;
}
input, select, button {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
}
button {
    background: #4facfe;
    color: white;
    border: none;
    cursor: pointer;
}
button:hover {
    background: #00c6ff;
}
.switch {
    margin-top: 10px;
}
.switch a {
    color: #4facfe;
    text-decoration: none;
}
.message {
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 10px;
}
.success {
    background: #d4edda;
    color: #155724;
}
.error {
    background: #f8d7da;
    color: #721c24;
}
</style>
</head>
<body>

<div class="card">
    <h2>Register</h2>
    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
        <button type="submit">Register</button>
    </form>
    <div class="switch">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>

</body>
</html>
