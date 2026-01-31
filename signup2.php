<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "dsa_project");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {

    $reg_no   = $_POST['reg_no'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // secure password
    $phone    = $_POST['phone'];
    $email    = $_POST['email'];

    // Prepared statement
    $stmt = $conn->prepare(
        "INSERT INTO `table` (reg_no, password, phone, email) VALUES ($reg_no, $password, $phone, $email)"
    );
    // $stmt->bind_param("ssss", $reg_no, $password, $phone, $email);

    if ($stmt->execute()) {
        header("Location: index.php");
    } else {
        echo "<script>alert('Error! Please try again.');</script>";
    }

    $stmt->close();
}

$conn->close();
?>