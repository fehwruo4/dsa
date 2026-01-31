<?php
$conn = mysqli_connect("localhost", "root", "", "dsa_project");
if (!$conn) {
    die("Database connection failed");
}

// helper function
function showField($value, $placeholder) {
    return !empty($value)
        ? htmlspecialchars($value)
        : "<span class='text-muted'>$placeholder</span>";
}

// Get selected department from query string, default = "All"
$selectedDept = isset($_GET['department']) ? $_GET['department'] : 'All';

// Build SQL query based on selected department
if ($selectedDept === 'All') {
    $query = "SELECT * FROM `table`";
} else {
    $selectedDept = mysqli_real_escape_string($conn, $selectedDept);
    $query = "SELECT * FROM `table` WHERE department='$selectedDept'";
}

$result = mysqli_query($conn, $query);

// List of departments for dropdown
$departments = ['All', 'AI', 'CS', 'CY', 'SE'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }
        .navbar { background: #2c3e50; }
        .hero { background: #3498db; color: white; padding: 50px 20px; text-align: center; border-radius: 0 0 15px 15px; }
        .student-card { border-radius: 14px; transition: 0.3s; }
        .student-card:hover { transform: translateY(-6px); box-shadow: 0 12px 25px rgba(0,0,0,0.15); }
        .student-img { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 2px solid #ddd; }
        .img-placeholder { width: 100px; height: 100px; border-radius: 50%; border: 2px dashed #bbb; display:flex; align-items:center; justify-content:center; color:#999; margin:auto; }
        a { text-decoration: none; color: inherit; }
        .nav-link { color: #fff !important; margin-left: 15px; }

        /* Responsive tweaks */
        @media (max-width: 768px) {
            .student-img, .img-placeholder { width: 80px; height: 80px; }
            .hero { padding: 40px 15px; }
        }
        @media (max-width: 576px) {
            .student-img, .img-placeholder { width: 60px; height: 60px; }
            .hero { padding: 30px 10px; font-size: 14px; }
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
            <a class="nav-link d-inline" href="admin.php">Admin</a>
            <a class="nav-link d-inline" href="login.php">Login</a>
        </div>
    </div>
</nav>

<!-- HERO & FILTER -->
<div class="hero">
    <h1>Welcome addmin</h1>
    <p>Here you can view, edit, delete and manage student record</p>

    <!-- Department Filter Dropdown -->
    <form method="get" class="d-inline-block mt-3">
        <select name="department" class="form-select d-inline-block w-auto" onchange="this.form.submit()">
            <?php
            foreach ($departments as $dept) {
                $selected = ($selectedDept === $dept) ? 'selected' : '';
                echo "<option value='$dept' $selected>$dept</option>";
            }
            ?>
        </select>
    </form>
</div>

<!-- STUDENT CARDS -->
<div class="container my-5">
    <div class="row g-4">
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                    <a href="record.php?reg_no=<?= urlencode($row['reg_no']) ?>">
                        <div class="card student-card p-4 text-center">
                            <?php
                            if (!empty($row['picture']) && file_exists("uploads/".$row['picture'])) {
                                echo '<img src="uploads/'.htmlspecialchars($row['picture']).'" class="student-img mx-auto mb-3">';
                            } else {
                                echo '<div class="img-placeholder mb-3">Image</div>';
                            }
                            ?>
                            <h6 class="fw-bold"><?= htmlspecialchars($row['fullname']) ?></h6>
                            <small><?= htmlspecialchars($row['reg_no']) ?></small>
                            <div><small class="text-muted"><?= htmlspecialchars($row['department']) ?></small></div>
                        </div>
                    </a>
                </div>
            <?php } ?>
        <?php else: ?>
            <div class="col-12 text-center text-danger">
                <h5>No students found in <?= htmlspecialchars($selectedDept) ?> department.</h5>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
