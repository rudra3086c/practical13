<?php
include "db.php"; // include database connection

$username = $password = $role = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = isset($_POST['username']) ? htmlspecialchars(trim($_POST['username'])) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $role     = isset($_POST['role']) ? htmlspecialchars(trim($_POST['role'])) : '';

    if (empty($username) || empty($password) || empty($role)) {
        echo "<p style='color:red;'>All fields are required!</p>";
    } elseif (strlen($password) < 6) {
        echo "<p style='color:red;'>Password must be at least 6 characters!</p>";
    } else {
        // Check if username already exists
        $check_sql = "SELECT id FROM users WHERE username = ?";
        $stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            echo "<p style='color:red;'>Username already exists! Choose another.</p>";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insert_sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $insert_sql);
            mysqli_stmt_bind_param($stmt, "sss", $username, $hashedPassword, $role);

            if (mysqli_stmt_execute($stmt)) {
                echo "<p style='color:green;'>User registered successfully!</p>";
            } else {
                echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
            }
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body>
<h2>Register</h2>
<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    Role: 
    <select name="role">
        <option value="admin">Admin</option>
        <option value="user">User</option>
    </select><br><br>
    <button type="submit">Register</button>
</form>
</body>
</html>
