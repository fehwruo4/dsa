<?php
$conn = mysqli_connect("localhost", "root", "", "dsa_project");
if (!$conn) {
    die("Database connection failed");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }
        .navbar {
            background: #2c3e50;
        }
        .hero {
            background: #3498db;
            color: white;
            padding: 80px 20px;
            text-align: center;
        }
        .student-card {
            border-radius: 12px;
            transition: 0.3s;
            cursor: pointer;
        }
        .student-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .student-img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 50%;
        }
        a {
            text-decoration: none;
            color: inherit;
        }
        .nav-link {
            color: #fff !important;
            margin-left: 15px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand fw-bold" href="#">Student Management System</a>

    <div class="ms-auto">
        <a class="nav-link d-inline" href="index.php">Home</a>
        <a class="nav-link d-inline" href="admin.php">Admin</a>
        <a class="nav-link d-inline" href="login.php">Login</a>
    </div>
</nav>

<?php
/* ===========================
   STUDENT DETAIL VIEW
=========================== */
if (isset($_GET['reg_no'])) {

    $reg_no = $_GET['reg_no'];
    $result = mysqli_query($conn, "SELECT * FROM `table` WHERE reg_no='$reg_no'");
    $row = mysqli_fetch_assoc($result);
?>

    <div class="container">
        <div class="card mx-auto mt-5 p-4 text-center" style="max-width:500px;">

            <?php if (!empty($row['image'])) { ?>
                <img src="uploads/<?php echo $row['image']; ?>" class="student-img mx-auto mb-3">
            <?php } ?>

            <h4 class="fw-bold"><?php echo $row['reg_no']; ?></h4>
            <p><strong>Email:</strong> <?php echo $row['email']; ?></p>
            <p><strong>Phone:</strong> <?php echo $row['phone']; ?></p>

            <a href="students.php" class="btn btn-primary mt-3">⬅ Back to Records</a>
        </div>
    </div>

<?php
}
/* ===========================
   STUDENTS CARDS VIEW
=========================== */
else {
    $result = mysqli_query($conn, "SELECT * FROM `table`");
?>

    <!-- HERO SECTION -->
    <div class="hero">
        <h1>Welcome Admin</h1>
        <p>View and manage student records efficiently</p>
    </div>

    <!-- STUDENT CARDS -->
    <div class="container my-5">
        <div class="row g-4">

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                    <a href="record.php?reg_no=<?php echo $row['reg_no']; ?>">
                        <div class="card student-card p-4 text-center">

                            <?php if (!empty($row['image'])) { ?>
                                <img src="uploads/<?php echo $row['image']; ?>" class="student-img mx-auto mb-3">
                            <?php } ?>

                            <h5 class="fw-bold"><?php echo $row['reg_no']; ?></h5>
                            <p class="mb-1"><?php echo $row['email']; ?></p>
                            <small><?php echo $row['phone']; ?></small>

                        </div>
                    </a>
                </div>
            <?php } ?>

        </div>
    </div>

<?php } ?>

</body>
</html>
