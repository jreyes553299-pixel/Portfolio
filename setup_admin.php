<?php
require_once 'config/db.php';

// Password to set
$password = 'admin123';
$username = 'admin';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);

    if ($stmt->rowCount() > 0) {
        echo "Admin user 'admin' already exists.<br>";
        echo "Updating password to 'admin123'...<br>";
        $update = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
        $update->execute([$hashed_password, $username]);
        echo "Password updated successfully.<br>";
    } else {
        echo "Creating admin user...<br>";
        $insert = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $insert->execute([$username, $hashed_password]);
        echo "Admin user created successfully.<br>";
    }

    echo "<hr>";
    echo "<strong>Setup Complete!</strong><br>";
    echo "Username: <code>admin</code><br>";
    echo "Password: <code>admin123</code><br>";
    echo "<br><a href='login.php'>Go to Login</a>";

} catch (PDOException $e) {
    die("ERROR: " . $e->getMessage());
}
?>