<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "dsa_project");
if (!$conn) die("Database connection failed");

// Check if logged in
if (!isset($_SESSION['reg_no'])) {
    echo "<div class='container my-5 text-center text-danger'>You are not logged in. <a href='login.php'>Login here</a></div>";
    exit;
}

$reg_no = mysqli_real_escape_string($conn, $_SESSION['reg_no']);

// Fetch student
$result = mysqli_query($conn, "SELECT * FROM `table` WHERE reg_no='$reg_no'");
$row = mysqli_fetch_assoc($result);
if (!$row) {
    echo "<div class='container my-5 text-center text-danger'>Student not found</div>";
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname   = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $phone      = mysqli_real_escape_string($conn, $_POST['phone']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $semester   = mysqli_real_escape_string($conn, $_POST['semester']);
    $section    = mysqli_real_escape_string($conn, $_POST['section']);
    $address    = mysqli_real_escape_string($conn, $_POST['address']);

    // Handle picture upload
    if (isset($_FILES['picture']) && $_FILES['picture']['error'] === 0) {
        $filename = time() . '_' . basename($_FILES['picture']['name']);
        $target = "uploads/$filename";
        if (move_uploaded_file($_FILES['picture']['tmp_name'], $target)) {
            // delete old picture
            if (!empty($row['picture']) && file_exists("uploads/".$row['picture'])) {
                unlink("uploads/".$row['picture']);
            }
        }
    } else {
        $filename = $row['picture']; // keep old picture
    }

    $update = "UPDATE `table` SET
        fullname='$fullname',
        email='$email',
        phone='$phone',
        department='$department',
        semester='$semester',
        section='$section',
        address='$address',
        picture='$filename'
        WHERE reg_no='$reg_no'";

    if (mysqli_query($conn, $update)) {
        $_SESSION['message'] = "Profile updated successfully!";
        header("Location: student.php");
        exit;
    } else {
        $error = "Update failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile - Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .navbar { background: #2c3e50; }
        .student-img {
            width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 2px solid #ddd;
        }
        .img-placeholder {
            width: 120px; height: 120px; border-radius: 50%; border: 2px dashed #bbb;
            display:flex; align-items:center; justify-content:center; color:#999; margin:auto;
        }
        @media (max-width: 576px) {
            .student-img, .img-placeholder { width: 80px; height: 80px; }
            .btn { font-size: 14px; padding: 6px 12px; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark px-3">
    <span class="navbar-brand fw-bold">Student Management System</span>
</nav>

<div class="container my-5">
    <div class="card p-4 mx-auto" style="max-width:700px;">
        <h4 class="text-center mb-4">Edit Profile</h4>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="text-center mb-3">
                <?php
                if (!empty($row['picture']) && file_exists("uploads/".$row['picture'])) {
                    echo '<img src="uploads/'.htmlspecialchars($row['picture']).'" class="student-img mb-2">';
                } else {
                    echo '<div class="img-placeholder mb-2">Image</div>';
                }
                ?>
                <input type="file" name="picture" class="form-control mt-2">
            </div>

            <div class="row g-3">
                <div class="col-md-6 col-12">
                    <label class="fw-bold">Full Name</label>
                    <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($row['fullname']) ?>" required>
                </div>
                <div class="col-md-6 col-12">
                    <label class="fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($row['email']) ?>" required>
                </div>
                <div class="col-md-6 col-12">
                    <label class="fw-bold">Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($row['phone']) ?>" required>
                </div>
                <div class="col-md-6 col-12">
                    <label class="fw-bold">Department</label>
                    <select name="department" class="form-control" required>
                        <?php
                            $departments = ['AI', 'CS', 'CY', 'SE'];
                            foreach ($departments as $dept) {
                                $selected = ($row['department'] === $dept) ? 'selected' : '';
                                echo "<option value='$dept' $selected>$dept</option>";
                            }
                        ?>
                    </select>
                </div>

                <div class="col-md-6 col-12">
                    <label class="fw-bold">Semester</label>
                    <input type="text" name="semester" class="form-control" value="<?= htmlspecialchars($row['semester']) ?>" required>
                </div>
                <div class="col-md-6 col-12">
                    <label class="fw-bold">Section</label>
                    <input type="text" name="section" class="form-control" value="<?= htmlspecialchars($row['section']) ?>" required>
                </div>
                <div class="col-12">
                    <label class="fw-bold">Address</label>
                    <textarea name="address" class="form-control" rows="2" required><?= htmlspecialchars($row['address']) ?></textarea>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success px-4">💾 Save</button>
                <a href="student.php" class="btn btn-secondary ms-2">⬅ Back</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
