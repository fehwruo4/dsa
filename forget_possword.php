<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "dsa_project");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $reg_no = trim($_POST['reg_no']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validation
    if (empty($reg_no) || empty($new_password) || empty($confirm_password)) {
        echo "<script>alert('All fields are required');</script>";
        
    }
    else{

    if ($new_password !== $confirm_password) {
        echo "<script>alert('Passwords do not match');</script>";
        //exit;
    }
    else{

    // Check if user exists
    $check = $conn->prepare(
        "SELECT reg_no FROM `table` WHERE reg_no = ?"
    );
    $check->bind_param("s", $reg_no);
    $check->execute();
    $check->store_result();

    if ($check->num_rows == 1) {

        // Update password (plain text)
        $update = $conn->prepare(
            "UPDATE `table` SET password = ? WHERE reg_no = ?"
        );
        $update->bind_param("ss", $new_password, $reg_no);

        if ($update->execute()) {
            echo "<script>alert('Password reset successfully');</script>";
            header("Location: login.php");
        } else {
            echo "<script>alert('Error updating password');</script>";
        }

        $update->close();

    } else {
        echo "<script>alert('User not found');</script>";
    }

    $check->close();
}
}
  
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password | Student Management System</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        min-height: 100vh;
        background: linear-gradient(135deg, #3498db, #2c3e50);
    }

    /* ===== Header ===== */
    header {
        background: #2c3e50;
        color: white;
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }

    header h1 {
        font-size: 22px;
    }

    nav a {
        color: white;
        margin-left: 15px;
        text-decoration: none;
        font-size: 16px;
    }

    nav a:hover {
        text-decoration: underline;
    }

    /* ===== Page Content ===== */
    .page-wrapper {
        min-height: calc(100vh - 70px);
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .form-container {
        background: white;
        padding: 30px;
        width: 100%;
        max-width: 420px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #2c3e50;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }

    .input-wrapper {
        position: relative;
    }

    .input-wrapper input {
        width: 100%;
        padding: 10px 40px 10px 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
        font-size: 15px;
    }

    .input-wrapper input:focus {
        outline: none;
        border-color: #3498db;
    }

    .toggle-password {
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        font-size: 14px;
        color: #3498db;
    }

    .submit-btn {
        width: 100%;
        padding: 12px;
        border: none;
        background: #3498db;
        color: white;
        font-size: 16px;
        cursor: pointer;
        border-radius: 5px;
        margin-top: 10px;
    }

    .submit-btn:hover {
        background: #2980b9;
    }

    .back-link {
        text-align: center;
        margin-top: 15px;
        font-size: 14px;
    }

    .back-link a {
        color: #3498db;
        text-decoration: none;
    }

    .back-link a:hover {
        text-decoration: underline;
    }

    /* ===== Mobile ===== */
    @media (max-width: 600px) {
        header {
            text-align: center;
        }

        nav {
            margin-top: 10px;
            width: 100%;
        }

        nav a {
            display: inline-block;
            margin: 5px 10px;
        }
    }
</style>
</head>
<body>

<!-- Header -->
<header>
    <h1>Student Management System</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
        <a href="#">Contact</a>
    </nav>
</header>

<!-- Forgot Password Form -->
<div class="page-wrapper">
    <div class="form-container">
        <h2>Forgot Password</h2>

        <form action="forget_possword.php" method="POST">
            <div class="form-group">
                <label>Registration Number</label>
                <div class="input-wrapper">
                    <input type="text" id="regno" name="reg_no" placeholder="Enter registration number">
                </div>
            </div>

            <div class="form-group">
                <label>New Password</label>
                <div class="input-wrapper">
                    <input type="password" id="newPassword" name="new_password" placeholder="Enter new password">
                    <button type="button" class="toggle-password" onclick="togglePassword('newPassword', this)">Show</button>
                </div>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <div class="input-wrapper">
                    <input type="password" id="confirmPassword" name="confirm_password" placeholder="Confirm new password">
                    <button type="button" class="toggle-password" onclick="togglePassword('confirmPassword', this)">Show</button>
                </div>
            </div>

            <button type="submit" class="submit-btn">Reset Password</button>
        </form>

        <div class="back-link">
            <p><a href="login.php">← Back to Login</a></p>
        </div>
    </div>
</div>

<script>
    function togglePassword(fieldId, btn) {
        const field = document.getElementById(fieldId);

        if (field.type === "password") {
            field.type = "text";
            btn.textContent = "Hide";
        } else {
            field.type = "password";
            btn.textContent = "Show";
        }
    }

</script>

</body>
</html>
