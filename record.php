<?php
$conn = mysqli_connect("localhost", "root", "", "dsa_project");
if (!$conn) {
    die("Database connection failed");
}

/* =======================
   DELETE STUDENT (RUNS FIRST)
======================= */
if (isset($_GET['delete']) && $_GET['delete'] == '1' && isset($_GET['reg_no'])) {
    $reg_no = mysqli_real_escape_string($conn, $_GET['reg_no']);
    mysqli_query($conn, "DELETE FROM `table` WHERE reg_no='$reg_no'");
    header("Location: admin.php?msg=deleted");
    exit;
}

if(isset($_POST['delete_btn'])){
    $reg_no = $_POST['reg_no'];
    $query = "DELETE FROM `table` WHERE reg_no='$reg_no'";
    $query_run = mysqli_query($conn, $query);
    if ($query_run) {
        echo "<script>alert('Record deleted successfully!');</script>";
        //$_SESSION['status'] = "Data deleted successfully! ";
        //header('Location: record.php');
    }
    else {
        $_SESSION['status'] = "Deletion failed! ";
        header('Location: record.php');
    }
}

// helper
function showField($value, $placeholder) {
    return !empty($value)
        ? htmlspecialchars($value)
        : "<span class='text-muted'>$placeholder</span>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }
        .navbar { background: #2c3e50; }
        .hero { background: #3498db; color: white; padding: 70px 20px; text-align: center; }
        .student-card { border-radius: 14px; transition: 0.3s; }
        .student-card:hover { transform: translateY(-6px); box-shadow: 0 12px 25px rgba(0,0,0,0.15); }

        .student-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ddd;
        }

        .img-placeholder {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 2px dashed #bbb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            margin: auto;
        }
        /* Action buttons container */
.action-buttons {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 16px;              /* equal spacing */
    flex-wrap: wrap;        /* responsive */
}

/* Make buttons same width on desktop */
.action-buttons .btn {
    min-width: 120px;
}

/* Mobile optimization */
@media (max-width: 576px) {
    .action-buttons {
        flex-direction: column;
        gap: 10px;
    }

    .action-buttons .btn {
        width: 100%;
        max-width: 260px;
    }
}


        .field-box {
            border: 1px dashed #ccc;
            padding: 10px;
            border-radius: 6px;
            min-height: 42px;
            background: #fff;
        }

        a { text-decoration: none; color: inherit; }
        .nav-link { color: #fff !important; margin-left: 15px; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark px-4">
    <span class="navbar-brand fw-bold">Student Management System</span>
    <div class="ms-auto">
        <a class="nav-link d-inline" href="index.php">Home</a>
        <a class="nav-link d-inline" href="admin.php">Admin</a>
        <a class="nav-link d-inline" href="login.php">Login</a>
    </div>
</nav>

<?php
/* =======================
   STUDENT DETAIL VIEW
======================= */
if (isset($_GET['reg_no'])) {

    $reg_no = mysqli_real_escape_string($conn, $_GET['reg_no']);
    $result = mysqli_query($conn, "SELECT * FROM `table` WHERE reg_no='$reg_no'");
    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        echo "<div class='container my-5 text-center text-danger'>Student not found</div>";
        exit;
    }
?>

<div class="container my-5">
    <div class="card p-4 mx-auto" style="max-width:700px;">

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
            <div class="col-md-6">
                <label class="fw-bold">Reg No</label>
                <div class="field-box"><?php echo $row['reg_no'] ?></div>
            </div>

            <div class="col-md-6">
                <label class="fw-bold">Full Name</label>
                <div class="field-box"><?= showField($row['fullname'], "Full Name") ?></div>
            </div>

            <div class="col-md-6">
                <label class="fw-bold">Email</label>
                <div class="field-box"><?= showField($row['email'], "Email") ?></div>
            </div>

            <div class="col-md-6">
                <label class="fw-bold">Phone</label>
                <div class="field-box"><?= showField($row['phone'], "Phone") ?></div>
            </div>

            <div class="col-md-6">
                <label class="fw-bold">Department</label>
                <div class="field-box"><?= showField($row['department'], "Department") ?></div>
            </div>

            <div class="col-md-6">
                <label class="fw-bold">Semester</label>
                <div class="field-box"><?= showField($row['semester'], "Semester") ?></div>
            </div>

            <div class="col-md-6">
                <label class="fw-bold">Section</label>
                <div class="field-box"><?= showField($row['section'], "Section") ?></div>
            </div>

            <div class="col-12">
                <label class="fw-bold">Address</label>
                <div class="field-box"><?= showField($row['address'], "Address") ?></div>
            </div>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="action-buttons mt-4">
    <a href="edit.php?reg_no=<?= urlencode($row['reg_no']) ?>" class="btn btn-warning">
        ✏ Edit
    </a>

    <form action="record.php" method="POST" class="d-inline">
        <input type="hidden" name="reg_no" value="<?= htmlspecialchars($row['reg_no']) ?>">
        <button type="submit" name="delete_btn" class="btn btn-danger">
            🗑 Delete
        </button>
    </form>

    <a href="admin.php" class="btn btn-secondary">
        ⬅ Back
    </a>
</div>

    </div>
</div>

<?php
}
else {
    $result = mysqli_query($conn, "SELECT * FROM `table`");
?>

<div class="hero">
    <h1>Student Records</h1>
    <p>Click any student to view full details</p>
</div>

<div class="container my-5">
    <div class="row g-4">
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

                    </div>
                </a>
            </div>
        <?php } ?>
    </div>
</div>

<?php } ?>

</body>
</html>
