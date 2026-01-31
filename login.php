<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "dsa_project");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $reg_no   = trim($_POST['reg_no']); // can be reg_no OR email
    $password = trim($_POST['password']);

    if (empty($reg_no) || empty($password)) {
        echo "<script>alert('Please enter username and password');</script>";
        header("Location: login.php");
    }


            if($reg_no === "admin" && $password === "12345" ){
                header("Location: admin.php");
            }
            else{

    // Fetch user
    $stmt = $conn->prepare(
        "SELECT reg_no, password FROM `table`
         WHERE reg_no = ? OR email = ?"
    );
    $stmt->bind_param("ss", $reg_no, $reg_no);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {

        // Get DB values
        $stmt->bind_result($db_reg_no, $db_password);
        $stmt->fetch();

        session_start();

        // Compare plain text password
        if ($password === $db_password) {
            $_SESSION['reg_no'] = $db_reg_no;
            //echo "<script>alert('Login successful');</script>";
            header("Location: student.php");
            exit;

        } else {
            echo "<script>alert('Invalid password');</script>";
        }

    } else {
        echo "<script>alert('User not found');</script>";
    }

    $stmt->close();
                
            }
}


$conn->close();
?>




<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Student Management System</title>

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

    /* ===== Login Section ===== */
    .login-wrapper {
        min-height: calc(100vh - 70px);
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .login-container {
        background: white;
        padding: 30px;
        width: 100%;
        max-width: 400px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .login-container h2 {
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

    .login-btn {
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

    .login-btn:hover {
        background: #2980b9;
    }

    .extra-links {
        text-align: center;
        margin-top: 15px;
        font-size: 14px;
    }

    .extra-links a {
        color: #3498db;
        text-decoration: none;
    }

    .extra-links a:hover {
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
        <a href="signup.php">Signup</a>
    </nav>
</header>

<!-- Login -->
<div class="login-wrapper">
    <div class="login-container">
        <h2>Login</h2>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Username</label>
                <div class="input-wrapper">
                    <input type="text" placeholder="Enter username" name="reg_no" id="reg_no">
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <input type="password" id="password" placeholder="Enter password" name="password">
                    <button type="button" class="toggle-password" onclick="togglePassword()">Show</button>
                </div>
            </div>

            <button type="submit" class="login-btn">Login</button>
        </form>

        <div class="extra-links">
            <p><a href="forget_possword.php">Forgot Password?</a></p>
            <p><a href="signup.php">Create Account</a></p>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const password = document.getElementById("password");
        const btn = document.querySelector(".toggle-password");

        if (password.type === "password") {
            password.type = "text";
            btn.textContent = "Hide";
        } else {
            password.type = "password";
            btn.textContent = "Show";
        }
    }

    function validateLogin() {
        const username = document.getElementById("username").value.trim();
        const password = document.getElementById("password").value.trim();

        if (username === "" || password === "") {
            alert("Please fill in all fields");
            return false;
        }

        // Demo credentials
        if (username === "admin" && password === "admin123") {
            alert("Login successful!");
        } else {
            alert("Invalid username or password");
        }

        return false;
    }
</script>

</body>
</html>
