<?php
session_start(); // start session

$conn = mysqli_connect("localhost", "root", "", "dsa_project");
if (!$conn) {
    die("Database connection failed");
}

// helper
function showField($value, $placeholder) {
    return !empty($value)
        ? htmlspecialchars($value)
        : "<span class='text-muted'>$placeholder</span>";
}

// Check if user is logged in
if (!isset($_SESSION['reg_no'])) {
    echo "<div class='container my-5 text-center text-danger'>You are not logged in. <a href='login.php'>Login here</a></div>";
    exit;
}

$reg_no = mysqli_real_escape_string($conn, $_SESSION['reg_no']);
$result = mysqli_query($conn, "SELECT * FROM `table` WHERE reg_no='$reg_no'");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<div class='container my-5 text-center text-danger'>Student not found</div>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile - Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }
        .navbar { background: #2c3e50; }
        .student-card { border-radius: 14px; transition: 0.3s; }
        .student-card:hover { transform: translateY(-6px); box-shadow: 0 12px 25px rgba(0,0,0,0.15); }

        .student-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ddd;
        }

        .img-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 2px dashed #bbb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            margin: auto;
        }

        .field-box {
            border: 1px dashed #ccc;
            padding: 10px;
            border-radius: 6px;
            min-height: 42px;
            background: #fff;
            word-break: break-word;
        }

        a { text-decoration: none; color: inherit; }
        .nav-link { color: #fff !important; margin-left: 15px; }

        /* Responsive tweaks */
        @media (max-width: 768px) {
            .student-img, .img-placeholder { width: 100px; height: 100px; }
            .field-box { min-height: 38px; font-size: 14px; }
            .btn { font-size: 14px; padding: 6px 12px; }
        }

        @media (max-width: 576px) {
            .student-img, .img-placeholder { width: 80px; height: 80px; }
            .field-box { min-height: 34px; font-size: 13px; }
            .card { padding: 20px; }
            .navbar .nav-link { margin-left: 10px; font-size: 14px; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark px-3">
    <span class="navbar-brand fw-bold">Student Management System</span>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <div class="ms-auto">
            <a class="nav-link d-inline" href="index.php">Home</a>
            <a class="nav-link d-inline" href="login.php">Login</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="card p-4 mx-auto student-card" style="max-width:700px;">

        <div class="text-center mb-4">
            <?php
            if (!empty($row['picture']) && file_exists("uploads/".$row['picture'])) {
                echo '<img src="uploads/'.htmlspecialchars($row['picture']).'" class="student-img">';
            } else {
                echo '<div class="img-placeholder">Image</div>';
            }
            ?>
        </div>

        <div class="row g-3">
            <div class="col-md-6 col-12">
                <label class="fw-bold">Reg No</label>
                <div class="field-box"><?= showField($row['reg_no'], "Reg No") ?></div>
            </div>
            <div class="col-md-6 col-12">
                <label class="fw-bold">Full Name</label>
                <div class="field-box"><?= showField($row['fullname'], "Full Name") ?></div>
            </div>
            <div class="col-md-6 col-12">
                <label class="fw-bold">Email</label>
                <div class="field-box"><?= showField($row['email'], "Email") ?></div>
            </div>
            <div class="col-md-6 col-12">
                <label class="fw-bold">Phone</label>
                <div class="field-box"><?= showField($row['phone'], "Phone") ?></div>
            </div>
            <div class="col-md-6 col-12">
                <label class="fw-bold">Department</label>
                <div class="field-box"><?= showField($row['department'], "Department") ?></div>
            </div>
            <div class="col-md-6 col-12">
                <label class="fw-bold">Semester</label>
                <div class="field-box"><?= showField($row['semester'], "Semester") ?></div>
            </div>
            <div class="col-md-6 col-12">
                <label class="fw-bold">Section</label>
                <div class="field-box"><?= showField($row['section'], "Section") ?></div>
            </div>
            <div class="col-12">
                <label class="fw-bold">Address</label>
                <div class="field-box"><?= showField($row['address'], "Address") ?></div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="student_edit.php" class="btn btn-warning px-4">✏ Edit</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
