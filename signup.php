<?php
// 1. Database connection
$conn = new mysqli("localhost", "root", "", "dsa_project");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $reg_no  = trim($_POST['reg_no']);
    $email   = trim($_POST['email']);
    $phone   = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 3. Basic validation
    if (empty($reg_no) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)) {
        echo "<script>alert('Please fill all fields');</script>";
        //exit;
    }
    else{

    if ($password !== $confirm_password) {
        echo "<script>alert('Password do not match!');</script>";
        //exit;
    }

    // 4. Hash password (important for security)
    $hashed_password = $password;

    // 5. Insert data using prepared statement
    $stmt = $conn->prepare(
        "INSERT INTO `table` (reg_no, password, phone, email) VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $reg_no, $hashed_password, $phone, $email);

    if ($stmt->execute()) {
        echo "<script>alert('Signup Success.');</script>";
        // header("Location: login.php"); // uncomment if you want redirect
    } else {
        echo "<script>alert('Error! Signup failed');</script>";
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
<title>Sign Up | Student Management System</title>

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
        max-width: 450px;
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

<!-- Signup Form -->
<div class="page-wrapper">
    <div class="form-container">
        <h2>Create Account</h2>

        <form action="signup.php" method="POST">
            <div class="form-group">
                <label>Student ID / Roll Number</label>
                <div class="input-wrapper">
                    <input type="text" id="studentId" placeholder="Enter student ID or roll number" name="reg_no" id="studentId">
                </div>
            </div>

            <div class="form-group">
                <label>Email Address (Username)</label>
                <div class="input-wrapper">
                    <input type="email" id="email" placeholder="Enter email address" name="email" id="email">
                </div>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <div class="input-wrapper">
                    <input type="tel" id="phone" placeholder="Enter phone number" name="phone" id="phone">
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <input type="password" id="password" placeholder="Create password" name="password" id="password">
                    <button type="button" class="toggle-password" onclick="togglePassword('password', this)">Show</button>
                </div>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <div class="input-wrapper">
                    <input type="password" id="confirmPassword" placeholder="Confirm password" name="confirm_password" id="confirmPassword">
                    <button type="button" class="toggle-password" onclick="togglePassword('confirmPassword', this)">Show</button>
                </div>
            </div>

            <button type="submit" class="submit-btn">Sign Up</button>
        </form>

        <div class="back-link">
            <p>Already have an account? <a href="login.php">Login</a></p>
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

    function validateSignup() {
        const studentId = document.getElementById("studentId").value.trim();
        const email = document.getElementById("email").value.trim();
        const phone = document.getElementById("phone").value.trim();
        const password = document.getElementById("password").value.trim();
        const confirmPassword = document.getElementById("confirmPassword").value.trim();

        if (!studentId || !email || !phone || !password || !confirmPassword) {
            alert("Please fill in all fields");
            return false;
        }

        if (phone.length < 10) {
            alert("Please enter a valid phone number");
            return false;
        }

        if (password.length < 6) {
            alert("Password must be at least 6 characters long");
            return false;
        }

        if (password !== confirmPassword) {
            alert("Passwords do not match");
            return false;
        }

        // Demo only – connect to backend later
        alert("Signup successful!");

        return false;
    }
</script>

</body>
</html>