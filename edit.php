<?php
$conn = mysqli_connect("localhost", "root", "", "dsa_project");
if (!$conn) {
    die("Database connection failed");
}

if (!isset($_GET['reg_no'])) {
    die("Invalid Request");
}

$reg_no = mysqli_real_escape_string($conn, $_GET['reg_no']);

// UPDATE LOGIC
if (isset($_POST['update'])) {

    $fullname   = $_POST['fullname'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $department = $_POST['department'];
    $semester   = $_POST['semester'];
    $section    = $_POST['section'];
    $address    = $_POST['address'];

    // IMAGE UPLOAD
    if (!empty($_FILES['picture']['name'])) {
        $picture = time() . "_" . $_FILES['picture']['name'];
        move_uploaded_file($_FILES['picture']['tmp_name'], "uploads/" . $picture);

        $query = "UPDATE `table` SET
            fullname='$fullname',
            email='$email',
            phone='$phone',
            department='$department',
            semester='$semester',
            section='$section',
            address='$address',
            picture='$picture'
            WHERE reg_no='$reg_no'";
    } else {
        $query = "UPDATE `table` SET
            fullname='$fullname',
            email='$email',
            phone='$phone',
            department='$department',
            semester='$semester',
            section='$section',
            address='$address'
            WHERE reg_no='$reg_no'";
    }

    mysqli_query($conn, $query);

    header("Location: record.php?reg_no=$reg_no");
    exit;
}

// FETCH DATA
$result = mysqli_query($conn, "SELECT * FROM `table` WHERE reg_no='$reg_no'");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }
        .form-card {
            max-width: 800px;
            margin: 60px auto;
        }
        .student-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
        }
        .img-placeholder {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 2px dashed #aaa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            margin: auto;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card form-card p-4">

        <h3 class="text-center mb-4">Edit Student Record</h3>

        <div class="text-center mb-4">
            <?php if (!empty($row['picture'])) { ?>
                <img src="uploads/<?php echo $row['picture']; ?>" class="student-img">
            <?php } else { ?>
                <div class="img-placeholder">Image</div>
            <?php } ?>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">

                <div class="col-md-6">
                    <label>Full Name</label>
                    <input type="text" name="fullname" class="form-control"
                        value="<?php echo $row['fullname']; ?>" placeholder="Full Name">
                </div>

                <div class="col-md-6">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control"
                        value="<?php echo $row['email']; ?>" placeholder="Email">
                </div>

                <div class="col-md-6">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control"
                        value="<?php echo $row['phone']; ?>" placeholder="Phone">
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


                <div class="col-md-6">
                    <label>Semester</label>
                    <input type="text" name="semester" class="form-control"
                        value="<?php echo $row['semester']; ?>" placeholder="Semester">
                </div>

                <div class="col-md-6">
                    <label>Section</label>
                    <input type="text" name="section" class="form-control"
                        value="<?php echo $row['section']; ?>" placeholder="Section">
                </div>

                <div class="col-12">
                    <label>Address</label>
                    <textarea name="address" class="form-control" rows="3"
                        placeholder="Address"><?php echo $row['address']; ?></textarea>
                </div>

                <div class="col-12">
                    <label>Change Image</label>
                    <input type="file" name="picture" class="form-control" accept="image/*">

                </div>

            </div>

            <div class="text-center mt-4">
                <button type="submit" name="update" class="btn btn-success px-4">💾 Update</button>
                <a href="record.php?reg_no=<?php echo $reg_no; ?>" class="btn btn-secondary ms-2">Cancel</a>
            </div>

        </form>
    </div>
</div>

</body>
</html>
