<?php
require_once "auth.php";
?>

<?php
require_once "config.php";

// Check ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Student ID");
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM admissionform WHERE id='$id'";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Student Record Not Found");
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f4f4;
        }

        .card {
            margin-top: 25px;
        }

        .preview-photo {

            width: 170px;
            height: 190px;

            border: 2px solid #000;

            object-fit: cover;

        }
    </style>

</head>

<body>

    <div class="container">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                <h3>Edit Student Admission</h3>

            </div>

            <div class="card-body">

                <form action="update.php" method="POST" enctype="multipart/form-data">

                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                    <div class="row">

                        <div class="col-md-3 text-center">

                            <?php
                            if (!empty($row['student_image']) && file_exists("../uploads/" . $row['student_image'])) {
                                ?>

                                <img src="../uploads/<?php echo $row['student_image']; ?>" class="preview-photo">

                                <?php
                            } else {
                                ?>

                                <img src="https://via.placeholder.com/170x190?text=No+Image" class="preview-photo">

                                <?php
                            }
                            ?>

                            <br><br>

                            <label class="form-label">

                                Change Photo

                            </label>

                            <input type="file" name="student_image" class="form-control">

                        </div>

                        <div class="col-md-9">

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label>Admission Date</label>

                                    <input type="date" name="admission_date" class="form-control"
                                        value="<?php echo $row['admission_date']; ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Student Name</label>

                                    <input type="text" name="student_name" class="form-control"
                                        value="<?php echo htmlspecialchars($row['student_name']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Father Name</label>

                                    <input type="text" name="father_name" class="form-control"
                                        value="<?php echo htmlspecialchars($row['father_name']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Business</label>

                                    <input type="text" name="business" class="form-control"
                                        value="<?php echo htmlspecialchars($row['business']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Mother Name</label>

                                    <input type="text" name="mother_name" class="form-control"
                                        value="<?php echo htmlspecialchars($row['mother_name']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Class</label>

                                    <input type="text" name="class" class="form-control"
                                        value="<?php echo htmlspecialchars($row['class']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Mobile Number</label>

                                    <input type="text" name="mobile" class="form-control"
                                        value="<?php echo htmlspecialchars($row['mobile']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Aadhaar Number</label>

                                    <input type="text" name="aadhaar" class="form-control"
                                        value="<?php echo htmlspecialchars($row['aadhaar']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Mother Tongue</label>

                                    <input type="text" name="mother_tongue" class="form-control"
                                        value="<?php echo htmlspecialchars($row['mother_tongue']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Jan Aadhaar</label>

                                    <input type="text" name="jan_aadhaar" class="form-control"
                                        value="<?php echo htmlspecialchars($row['jan_aadhaar']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Category</label>

                                    <input type="text" name="category" class="form-control"
                                        value="<?php echo htmlspecialchars($row['category']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Disability</label>

                                    <input type="text" name="disability" class="form-control"
                                        value="<?php echo htmlspecialchars($row['disability']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Religion</label>

                                    <input type="text" name="religion" class="form-control"
                                        value="<?php echo htmlspecialchars($row['religion']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Caste</label>

                                    <input type="text" name="caste" class="form-control"
                                        value="<?php echo htmlspecialchars($row['caste']); ?>">

                                </div>

                                <div class="col-md-12 mb-3">

                                    <label>Previous School</label>

                                    <input type="text" name="previous_school" class="form-control"
                                        value="<?php echo htmlspecialchars($row['previous_school']); ?>">

                                </div>
                                <div class="col-md-6 mb-3">

                                    <label>Date of Birth</label>

                                    <input type="date" name="dob" class="form-control"
                                        value="<?php echo $row['dob']; ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Birth Place</label>

                                    <input type="text" name="birth_place" class="form-control"
                                        value="<?php echo htmlspecialchars($row['birth_place']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>City</label>

                                    <input type="text" name="city" class="form-control"
                                        value="<?php echo htmlspecialchars($row['city']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>District</label>

                                    <input type="text" name="district" class="form-control"
                                        value="<?php echo htmlspecialchars($row['district']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>State</label>

                                    <input type="text" name="state" class="form-control"
                                        value="<?php echo htmlspecialchars($row['state']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Pincode</label>

                                    <input type="text" name="pincode" class="form-control"
                                        value="<?php echo htmlspecialchars($row['pincode']); ?>">

                                </div>

                                <div class="col-md-12 mb-3">

                                    <label>Residential Address</label>

                                    <textarea name="address" rows="3"
                                        class="form-control"><?php echo htmlspecialchars($row['address']); ?></textarea>

                                </div>

                                <hr>

                                <h4 class="text-primary mt-3">

                                    Medical Information

                                </h4>

                                <div class="col-md-6 mb-3">

                                    <label>Blood Group</label>

                                    <input type="text" name="blood_group" class="form-control"
                                        value="<?php echo htmlspecialchars($row['blood_group']); ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label>Identification Mark</label>

                                    <input type="text" name="identification_mark" class="form-control"
                                        value="<?php echo htmlspecialchars($row['identification_mark']); ?>">

                                </div>

                                <hr>

                                <h4 class="text-primary mt-3">

                                    Student Signature

                                </h4>

                                <div class="col-md-6 text-center">

                                    <?php

                                    if (
                                        !empty($row['student_signature']) &&
                                        file_exists("../uploads/" . $row['student_signature'])
                                    ) {

                                        ?>

                                        <img src="../uploads/<?php echo $row['student_signature']; ?>" width="180"
                                            height="90" style="border:1px solid #000; object-fit:contain;">

                                        <?php

                                    } else {

                                        echo "<p class='text-danger'>No Signature</p>";

                                    }

                                    ?>

                                    <br><br>

                                    <label>

                                        Upload New Student Signature

                                    </label>

                                    <input type="file" name="student_signature" class="form-control">

                                </div>

                                <div class="col-md-6 text-center">

                                    <h4 class="text-primary">

                                        Parent Signature

                                    </h4>

                                    <?php

                                    if (
                                        !empty($row['parent_signature']) &&
                                        file_exists("../uploads/" . $row['parent_signature'])
                                    ) {

                                        ?>

                                        <img src="../uploads/<?php echo $row['parent_signature']; ?>" width="180"
                                            height="90" style="border:1px solid #000; object-fit:contain;">

                                        <?php

                                    } else {

                                        echo "<p class='text-danger'>No Signature</p>";

                                    }

                                    ?>

                                    <br><br>

                                    <label>

                                        Upload New Parent Signature

                                    </label>

                                    <input type="file" name="parent_signature" class="form-control">

                                </div>

                            </div>
                            <div class="row mt-4">

                                <div class="col-md-12 text-center">

                                    <button type="submit" class="btn btn-success btn-lg">

                                        💾 Update Student

                                    </button>

                                    <a href="preview.php?id=<?php echo $row['id']; ?>"
                                        class="btn btn-info btn-lg text-white">

                                        👁 Preview

                                    </a>

                                    <a href="admissionform.php" class="btn btn-secondary btn-lg">

                                        ← Back

                                    </a>

                                </div>

                            </div>
                        </div>
                    </div>

                </form>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>