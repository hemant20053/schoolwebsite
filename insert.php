<?php
require_once "config.php";

// Sirf POST request allow
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admission.php");
    exit();
}

// =====================
// Upload Folder
// =====================

$uploadDir = "uploads/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// =====================
// Student Photo Upload
// =====================

$student_image = "";

if (isset($_FILES["student_image"]) && $_FILES["student_image"]["error"] == 0) {

    $student_image = time() . "_" . basename($_FILES["student_image"]["name"]);

    move_uploaded_file(
        $_FILES["student_image"]["tmp_name"],
        $uploadDir . $student_image
    );
}

// =====================
// Student Signature
// =====================

$student_signature = "";

if (isset($_FILES["student_signature"]) && $_FILES["student_signature"]["error"] == 0) {

    $student_signature = time() . "_student_" . basename($_FILES["student_signature"]["name"]);

    move_uploaded_file(
        $_FILES["student_signature"]["tmp_name"],
        $uploadDir . $student_signature
    );
}

// =====================
// Parent Signature
// =====================

$parent_signature = "";

if (isset($_FILES["parent_signature"]) && $_FILES["parent_signature"]["error"] == 0) {

    $parent_signature = time() . "_parent_" . basename($_FILES["parent_signature"]["name"]);

    move_uploaded_file(
        $_FILES["parent_signature"]["tmp_name"],
        $uploadDir . $parent_signature
    );
}

// =====================
// Form Data
// =====================

$admission_date = $_POST['admission_date'] ?? '';
$student_name = $_POST['student_name'] ?? '';
$father_name = $_POST['father_name'] ?? '';
$business = $_POST['business'] ?? '';
$mother_name = $_POST['mother_name'] ?? '';
$class = $_POST['class'] ?? '';
$aadhaar = $_POST['aadhaar'] ?? '';
$mobile = $_POST['mobile'] ?? '';
$mother_tongue = $_POST['mother_tongue'] ?? '';
$jan_aadhaar = $_POST['jan_aadhaar'] ?? '';
$category = $_POST['category'] ?? '';
$disability = $_POST['disability'] ?? '';
$religion = $_POST['religion'] ?? '';
$caste = $_POST['caste'] ?? '';
$previous_school = $_POST['previous_school'] ?? '';
$dob = $_POST['dob'] ?? '';
$birth_place = $_POST['birth_place'] ?? '';
$city = $_POST['city'] ?? '';
$district = $_POST['district'] ?? '';
$state = $_POST['state'] ?? '';
$address = $_POST['address'] ?? '';
$pincode = $_POST['pincode'] ?? '';
$blood_group = $_POST['blood_group'] ?? '';
$identification_mark = $_POST['identification_mark'] ?? '';

// =====================
// Insert Query
// =====================

$sql = "INSERT INTO admissionform
(
student_image,
admission_date,
student_name,
father_name,
business,
mother_name,
class,
aadhaar,
mobile,
mother_tongue,
jan_aadhaar,
category,
disability,
religion,
caste,
previous_school,
dob,
birth_place,
city,
district,
state,
address,
pincode,
blood_group,
identification_mark,
student_signature,
parent_signature
)

VALUES
(
'$student_image',
'$admission_date',
'$student_name',
'$father_name',
'$business',
'$mother_name',
'$class',
'$aadhaar',
'$mobile',
'$mother_tongue',
'$jan_aadhaar',
'$category',
'$disability',
'$religion',
'$caste',
'$previous_school',
'$dob',
'$birth_place',
'$city',
'$district',
'$state',
'$address',
'$pincode',
'$blood_group',
'$identification_mark',
'$student_signature',
'$parent_signature'
)";

$result = mysqli_query($conn, $sql);

if ($result) {

    $last_id = mysqli_insert_id($conn);

    header("Location: admin/preview.php?id=" . $last_id);
    exit();

} else {

    echo "Insert Failed : " . mysqli_error($conn);
}
?>