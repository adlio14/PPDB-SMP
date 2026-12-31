<?php
require_once '../config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM tbl_admin WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($admin = mysqli_fetch_assoc($result)) {
        // Verify password
        if (password_verify($password, $admin['password'])) {
            // Password is correct, start session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['username'];
            header("Location: index.php"); // Redirect to admin dashboard
            exit;
        } else {
            // Invalid password
            $_SESSION['error_message'] = "Username atau password salah.";
            header("Location: login.php");
            exit;
        }
    } else {
        // Invalid username
        $_SESSION['error_message'] = "Username atau password salah.";
        header("Location: login.php");
        exit;
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
} else {
    header("Location: login.php");
    exit;
}
?>