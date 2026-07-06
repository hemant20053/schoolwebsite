<?php
require_once "auth.php";
?>

<?php
require_once "config.php";

// Check Student ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Student ID");
}

$id = (int) $_GET['id'];

// Fetch Student Record
$sql = "SELECT * FROM admissionform WHERE id = $id";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Student Record Not Found.");
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Student Admission Preview</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f4f4;
        }

        .card {
            margin-top: 30px;
        }

        .profile-photo {

            width: 170px;
            height: 190px;

            border: 2px solid #000;

            object-fit: cover;

        }

        table td {

            padding: 10px;

            border: 1px solid #ddd;

        }

        table td:first-child {

            width: 260px;

            font-weight: bold;

            background: #f8f9fa;

        }
    </style>

</head>

<body>

    <div class="container">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                <div class="row">

                    <div class="col-md-8">

                        <h3>Student Admission Details</h3>

                    </div>

                    <div class="col-md-4 text-end">

                        <strong>Admission ID :
                            <?php echo $row['id']; ?>

                        </strong>

                    </div>

                </div>

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-3 text-center">

                        <?php
                        if (!empty($row['student_image']) && file_exists("../uploads/" . $row['student_image'])) {
                            ?>

                            <img src="../uploads/<?php echo $row['student_image']; ?>" class="profile-photo">

                            <?php
                        } else {
                            ?>

                            <img src="https://via.placeholder.com/170x190?text=No+Photo" class="profile-photo">

                            <?php
                        }
                        ?>

                    </div>

                    <div class="col-md-9">

                        <table class="table table-bordered">

                            <tr>

                                <td>Admission Date</td>

                                <td>
                                    <?php echo htmlspecialchars($row['admission_date']); ?>
                                </td>

                            </tr>

                            <tr>

                                <td>Student Name</td>

                                <td>
                                    <?php echo htmlspecialchars($row['student_name']); ?>
                                </td>

                            </tr>

                            <tr>

                                <td>Father Name</td>

                                <td>
                                    <?php echo htmlspecialchars($row['father_name']); ?>
                                </td>

                            </tr>

                            <tr>

                                <td>Mother Name</td>

                                <td>
                                    <?php echo htmlspecialchars($row['mother_name']); ?>
                                </td>

                            </tr>

                            <tr>

                                <td>Business</td>

                                <td>
                                    <?php echo htmlspecialchars($row['business']); ?>
                                </td>

                            </tr>

                            <tr>

                                <td>Class</td>

                                <td>
                                    <?php echo htmlspecialchars($row['class']); ?>
                                </td>

                            </tr>

                            <tr>

                                <td>Mobile Number</td>

                                <td>
                                    <?php echo htmlspecialchars($row['mobile']); ?>
                                </td>

                            </tr>

                            <tr>

                                <td>Aadhaar Number</td>

                                <td>
                                    <?php echo htmlspecialchars($row['aadhaar']); ?>
                                </td>

                            </tr>

                            <tr>

                                <td>Mother Tongue</td>

                                <td>
                                    <?php echo htmlspecialchars($row['mother_tongue']); ?>
                                </td>

                            </tr>

                            <tr>

                                <td>Jan Aadhaar Number</td>

                                <td>
                                    <?php echo htmlspecialchars($row['jan_aadhaar']); ?>
                                </td>

                            </tr>

                            <tr>

                                <td>Category</td>

                                <td>
                                    <?php echo htmlspecialchars($row['category']); ?>
                                </td>

                            </tr>

                            <tr>

                                <td>Physical Disability</td>

                                <td>
                                    <?php echo htmlspecialchars($row['disability']); ?>
                                </td>

                            </tr>

                            <tr>

                                <td>Religion</td>

                                <td>
                                    <?php echo htmlspecialchars($row['religion']); ?>
                                </td>

                            </tr>

                            <tr>

                                <td>Caste</td>

                                <td>
                                    <?php echo htmlspecialchars($row['caste']); ?>
                                </td>

                            </tr>

                            <tr>

                                <td>Previous School</td>

                                <td>
                                    <?php echo htmlspecialchars($row['previous_school']); ?>
                                </td>

                            </tr>

                        </table>

                    </div>

                </div>

                <hr>

                <h4 class="mt-4 mb-3 text-primary">

                    Birth & Address Details

                </h4>

                <table class="table table-bordered"></table>
                <tr>
                    <td>Date of Birth</td>
                    <td><?php echo htmlspecialchars($row['dob']); ?>
                    </td>
                </tr>

                <tr>
                    <td>Birth Place</td>
                    <td>
                        <?php echo htmlspecialchars($row['birth_place']); ?>
                    </td>
                </tr>

                <tr>
                    <td>City</td>
                    <td>
                        <?php echo htmlspecialchars($row['city']); ?>
                    </td>
                </tr>

                <tr>
                    <td>District</td>
                    <td>
                        <?php echo htmlspecialchars($row['district']); ?>
                    </td>
                </tr>

                <tr>
                    <td>State</td>
                    <td>
                        <?php echo htmlspecialchars($row['state']); ?>
                    </td>
                </tr>

                <tr>
                    <td>Residential Address</td>
                    <td>
                        <?php echo nl2br(htmlspecialchars($row['address'])); ?>
                    </td>
                </tr>

                <tr>
                    <td>Pincode</td>
                    <td>
                        <?php echo htmlspecialchars($row['pincode']); ?>
                    </td>
                </tr>

                </table>

                <h4 class="mt-4 mb-3 text-primary">
                    Medical Information
                </h4>

                <table class="table table-bordered">

                    <tr>
                        <td>Blood Group</td>
                        <td>
                            <?php echo htmlspecialchars($row['blood_group']); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Identification Mark</td>
                        <td>
                            <?php echo htmlspecialchars($row['identification_mark']); ?>
                        </td>
                    </tr>

                </table>

                <h4 class="mt-4 mb-3 text-primary">
                    Signatures
                </h4>

                <div class="row">

                    <div class="col-md-6 text-center">

                        <h5>Student Signature</h5>

                        <?php
                        if (!empty($row['student_signature']) && file_exists("../uploads/" . $row['student_signature'])) {
                            ?>

                            <img src="../uploads/<?php echo $row['student_signature']; ?>" width="180" height="90"
                                style="border:1px solid #000; object-fit:contain;">

                            <?php
                        } else {
                            echo "<p class='text-danger'>No Signature</p>";
                        }
                        ?>

                    </div>

                    <div class="col-md-6 text-center">

                        <h5>Parent Signature</h5>

                        <?php
                        if (!empty($row['parent_signature']) && file_exists("../uploads/" . $row['parent_signature'])) {
                            ?>

                            <img src="../uploads/<?php echo $row['parent_signature']; ?>" width="180" height="90"
                                style="border:1px solid #000; object-fit:contain;">

                            <?php
                        } else {
                            echo "<p class='text-danger'>No Signature</p>";
                        }
                        ?>

                    </div>

                </div>

                <hr>

                <div class="text-center mt-4 mb-3">

                    <a href="admissionform.php" class="btn btn-secondary">

                        ← Back

                    </a>

                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">

                        ✏ Edit

                    </a>

                    <button class="btn btn-success" onclick="window.print();">

                        🖨 Print

                    </button>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>