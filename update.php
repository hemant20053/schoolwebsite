<?php
require_once "auth.php";
require_once "../config.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: admissionform.php");
    exit();
}

$id = intval($_POST['id']);

// Fetch Old Record
$get = mysqli_query($conn, "SELECT * FROM admissionform WHERE id='$id'");

if (mysqli_num_rows($get) == 0) {
    die("Student Record Not Found.");
}

$old = mysqli_fetch_assoc($get);

// ----------------------
// Normal Fields
// ----------------------

$admission_date = mysqli_real_escape_string($conn, $_POST['admission_date']);
$student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
$father_name = mysqli_real_escape_string($conn, $_POST['father_name']);
$business = mysqli_real_escape_string($conn, $_POST['business']);
$mother_name = mysqli_real_escape_string($conn, $_POST['mother_name']);
$class = mysqli_real_escape_string($conn, $_POST['class']);
$aadhaar = mysqli_real_escape_string($conn, $_POST['aadhaar']);
$mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
$mother_tongue = mysqli_real_escape_string($conn, $_POST['mother_tongue']);
$jan_aadhaar = mysqli_real_escape_string($conn, $_POST['jan_aadhaar']);
$category = mysqli_real_escape_string($conn, $_POST['category']);
$disability = mysqli_real_escape_string($conn, $_POST['disability']);
$religion = mysqli_real_escape_string($conn, $_POST['religion']);
$caste = mysqli_real_escape_string($conn, $_POST['caste']);
$previous_school = mysqli_real_escape_string($conn, $_POST['previous_school']);
$dob = mysqli_real_escape_string($conn, $_POST['dob']);
$birth_place = mysqli_real_escape_string($conn, $_POST['birth_place']);
$city = mysqli_real_escape_string($conn, $_POST['city']);
$district = mysqli_real_escape_string($conn, $_POST['district']);
$state = mysqli_real_escape_string($conn, $_POST['state']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
$blood_group = mysqli_real_escape_string($conn, $_POST['blood_group']);
$identification_mark = mysqli_real_escape_string($conn, $_POST['identification_mark']);

// --------------------------------
// Student Photo
// --------------------------------

$student_image = $old['student_image'];

if (isset($_FILES['student_image']) && $_FILES['student_image']['error'] == 0) {

    if (!empty($old['student_image']) && file_exists("../uploads/" . $old['student_image'])) {
        unlink("../uploads/" . $old['student_image']);
    }

    $student_image = time() . "_" . $_FILES['student_image']['name'];

    move_uploaded_file(
        $_FILES['student_image']['tmp_name'],
        "../uploads/" . $student_image
    );
}

// --------------------------------
// Student Signature
// --------------------------------

$student_signature = $old['student_signature'];

if (isset($_FILES['student_signature']) && $_FILES['student_signature']['error'] == 0) {

    if (!empty($old['student_signature']) && file_exists("../uploads/" . $old['student_signature'])) {
        unlink("../uploads/" . $old['student_signature']);
    }

    $student_signature = time() . "_" . $_FILES['student_signature']['name'];

    move_uploaded_file(
        $_FILES['student_signature']['tmp_name'],
        "../uploads/" . $student_signature
    );
}

// --------------------------------
// Parent Signature
// --------------------------------

$parent_signature = $old['parent_signature'];

if (isset($_FILES['parent_signature']) && $_FILES['parent_signature']['error'] == 0) {

    if (!empty($old['parent_signature']) && file_exists("../uploads/" . $old['parent_signature'])) {
        unlink("../uploads/" . $old['parent_signature']);
    }

    $parent_signature = time() . "_" . $_FILES['parent_signature']['name'];

    move_uploaded_file(
        $_FILES['parent_signature']['tmp_name'],
        "../uploads/" . $parent_signature
    );
}

// --------------------------------
// Update Query
// --------------------------------

$sql = "UPDATE admissionform SET

student_image='$student_image',
admission_date='$admission_date',
student_name='$student_name',
father_name='$father_name',
business='$business',
mother_name='$mother_name',
class='$class',
aadhaar='$aadhaar',
mobile='$mobile',
mother_tongue='$mother_tongue',
jan_aadhaar='$jan_aadhaar',
category='$category',
disability='$disability',
religion='$religion',
caste='$caste',
previous_school='$previous_school',
dob='$dob',
birth_place='$birth_place',
city='$city',
district='$district',
`state`='$state',
`address`='$address',
pincode='$pincode',
blood_group='$blood_group',
identification_mark='$identification_mark',
student_signature='$student_signature',
parent_signature='$parent_signature'

WHERE id='$id'";

if (mysqli_query($conn, $sql)) {

    header("Location: preview.php?id=" . $id);
    exit();

} else {

    echo "Update Failed : " . mysqli_error($conn);

}

?>