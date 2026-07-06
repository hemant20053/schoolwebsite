<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Admission Form | School Management System</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="school logo.jpg" type="image/x-icon">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="school.css">
    <link rel="stylesheet" href="media.css">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, Helvetica, sans-serif;
        }

        .navbar {
            background: #0d6efd;
        }

        .navbar-brand img {
            width: 70px;
        }

        .navbar .nav-link {
            color: #fff !important;
            font-weight: 500;
            margin-left: 15px;
        }

        .navbar .nav-link:hover {
            color: #ffc107 !important;
        }

        .main-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, .12);
            margin-top: 30px;
            margin-bottom: 30px;
        }

        .school-logo {
            width: 120px;
        }

        .photo-box {
            width: 140px;
            height: 170px;
            border: 2px dashed #666;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: auto;
            font-size: 14px;
            color: #666;
        }

        .section-title {
            background: #0d6efd;
            color: #fff;
            padding: 12px;
            border-radius: 8px;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        footer {
            width: 100%;
        }
    </style>

</head>

<body>

    <!-- ================= NAVBAR START ================= -->

    <nav class="navbar navbar-expand-lg">

        <div class="container">

            <a class="navbar-brand" href="School.html">
                <img src="school logo.jpg" alt="School Logo">
            </a>

            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbar">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbar">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a href="School.html" class="nav-link">Home</a>
                    </li>

                    <li class="nav-item">
                        <a href="about.html" class="nav-link">About Us</a>
                    </li>

                    <li class="nav-item">
                        <a href="gallery.html" class="nav-link">Gallery</a>
                    </li>

                    <li class="nav-item">
                        <a href="Sports.php" class="nav-link">Sports</a>
                    </li>

                    <li class="nav-item">
                        <a href="contact.html" class="nav-link">Contact Us</a>
                    </li>

                </ul>

                <div class="toggle-container">
                    <label class="switch">
                        <input type="checkbox" id="themeToggle">
                        <span class="slider"></span>
                    </label>
                </div>

            </div>

        </div>

    </nav>

    <!-- ================= NAVBAR END ================= -->



    <div class="container">

        <label>Select Language</label>

        <select onchange="changeLanguage(this.value)">
            <option value="en">English</option>
            <option value="hi">हिन्दी</option>
        </select>

        <form action="insert.php" method="POST" enctype="multipart/form-data">

            <div class="card main-card">

                <div class="card-body">

                    <!-- ================= SCHOOL HEADER ================= -->

                    <div class="row align-items-center">

                        <div class="col-md-3 text-center">

                            <img src="logo sc bgr.png" class="school-logo img-fluid">

                        </div>

                        <div class="col-md-6 text-center">

                            <h3 class="fw-bold" data-key="schoolName">

                                SHAKAMBHARI VIDYA MANDIR

                            </h3>

                            <h5 data-key="schoolName">

                                शिक्षण संस्थान, आलनियावास

                            </h5>

                            <p data-key="schoolcode">

                                School Code :
                                <strong>08140200305</strong>

                                <br>

                                UDISE :
                                <strong>08140200305</strong>

                            </p>

                        </div>

                        <div class="col-md-3 text-center">

                            <div class="photo-box">

                                Passport Size Photo

                            </div>

                            <input type="file" name="student_image" class="form-control mt-3" required>

                        </div>

                    </div>

                    <hr>

                    <!-- ================= REGISTRATION SECTION ================= -->

                    <div class="section-title" data-key="registrationInfo">

                        Registration Information

                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Registration Number

                            </label>

                            <input type="text" class="form-control" value="97/1997-98" readonly>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Recognition Number

                            </label>

                            <input type="text" class="form-control" value="736/2017" readonly>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">

                                Admission Date

                            </label>

                            <input type="date" name="admission_date" class="form-control" required>

                        </div>

                    </div>

                    <hr>

                    <!-- ================= PERSONAL DETAILS START ================= -->

                    <div class="section-title">

                        Personal Details

                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <label class="form-label" data-key="studentName">

                                Student Name

                            </label>

                            <input type="text" name="student_name" class="form-control" required>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label" data-key="fatherName">

                                Father's Name

                            </label>

                            <input type="text" name="father_name" class="form-control" required>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label" data-key="business">

                                Business

                            </label>

                            <input type="text" name="business" class="form-control" required>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label" data-key="motherName">

                                Mother's Name

                            </label>

                            <input type="text" name="mother_name" class="form-control" required>

                        </div>
                        <!-- =========================
                        BIRTH & ADDRESS SECTION
                        ========================== -->

                        <hr>

                        <div class="section-title" data-key="birthAddress">
                            Birth & Address Details
                        </div>

                        <div class="row">

                            <div class="col-md-3 mb-3">
                                <label class="form-label" data-key="dob">
                                    Date of Birth
                                </label>

                                <input type="date" name="dob" class="form-control" required>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label" data-key="birthPlace">
                                    Birth Place
                                </label>

                                <input type="text" name="birth_place" class="form-control"
                                    placeholder="Enter Birth Place" required>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label" data-key="city">
                                    City
                                </label>

                                <input type="text" name="city" class="form-control" placeholder="Enter City" required>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label" data-key="district">
                                    District
                                </label>

                                <input type="text" name="district" class="form-control" placeholder="Enter District"
                                    required>
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-4 mb-3">

                                <label class="form-label" data-key="state">
                                    State
                                </label>

                                <input type="text" name="state" class="form-control" placeholder="Enter State" required>

                            </div>

                            <div class="col-md-5 mb-3">

                                <label class="form-label" data-key="address">
                                    Residential Address
                                </label>

                                <textarea name="address" rows="3" class="form-control" placeholder="Enter Full Address"
                                    required></textarea>

                            </div>

                            <div class="col-md-3 mb-3">

                                <label class="form-label" data-key="pincode">
                                    Pincode
                                </label>

                                <input type="text" name="pincode" maxlength="6" class="form-control"
                                    placeholder="Enter Pincode" required>

                            </div>

                        </div>

                        <!-- =========================
                        MEDICAL INFORMATION
                        ========================== -->

                        <hr>

                        <div class="section-title" data-key="medical">
                            Medical Information
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label" data-key="bloodGroup">
                                    Blood Group
                                </label>

                                <select name="blood_group" class="form-select">

                                    <option value="">
                                        Select Blood Group
                                    </option>

                                    <option value="A+">A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>

                                </select>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label" data-key="identification">
                                    Identification Mark
                                </label>

                                <input type="text" name="identification_mark" class="form-control"
                                    placeholder="Example: Mole on Chin">

                            </div>

                        </div>
                        <!-- =========================
                        SIGNATURE SECTION
                        ========================== -->

                        <hr>

                        <div class="section-title" data-key="signatureSection">
                            Student & Parent Signature
                        </div>

                        <div class="row">

                            <div class="col-md-6 text-center mb-4">

                                <label class="form-label fw-bold" data-key="studentSignature">
                                    Student Signature
                                </label>

                                <input type="file" name="student_signature" class="form-control"
                                    accept=".jpg,.jpeg,.png">

                                <small class="text-muted">
                                    Upload JPG, JPEG or PNG
                                </small>

                            </div>

                            <div class="col-md-6 text-center mb-4">

                                <label class="form-label fw-bold" data-key="parentSignature">
                                    Parent / Guardian Signature
                                </label>

                                <input type="file" name="parent_signature" class="form-control"
                                    accept=".jpg,.jpeg,.png">

                                <small class="text-muted">
                                    Upload JPG, JPEG or PNG
                                </small>

                            </div>

                        </div>

                        <hr>

                        <!-- =========================
                        DECLARATION
                        ========================== -->

                        <div class="form-check mb-4">

                            <input class="form-check-input" type="checkbox" id="agree" required>

                            <label class="form-check-label" for="agree" data-key="declaration">

                                I hereby declare that all the information entered in this admission form is true and
                                correct to the best of my knowledge.

                            </label>

                        </div>

                        <!-- =========================
                        SUBMIT BUTTONS
                        ========================== -->

                        <div class="text-center mb-4">

                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="fa-solid fa-paper-plane"></i>
                                <span data-key="submit">Submit Admission</span>
                            </button>

                            <button type="reset" class="btn btn-secondary btn-lg px-5 ms-2">
                                <i class="fa-solid fa-rotate"></i>
                                <span data-key="reset">Reset Form</span>
                            </button>

                        </div>

                    </div>
                </div>
            </div>

        </form>

    </div>

    <!-- =========================
    FOOTER
    ========================== -->

    <footer class="bg-primary text-white mt-5">

        <div class="container py-4">

            <div class="row">

                <div class="col-md-4 text-center">

                    <img src="school logo.jpg" width="70" class="mb-2">

                    <h5>
                        Shakambhari Vidya Mandir
                    </h5>

                </div>

                <div class="col-md-4">

                    <h5>Address</h5>

                    <p>

                        Surajgarh Road,
                        Alaniyawas,
                        Degana,
                        Nagaur,
                        Rajasthan - 341513

                    </p>

                </div>

                <div class="col-md-4">

                    <h5>Contact</h5>

                    <p>

                        <i class="fa-solid fa-phone"></i>

                        +91 8104731970

                    </p>

                    <p>

                        <i class="fa-solid fa-envelope"></i>

                        info@school.com

                    </p>

                </div>

            </div>

            <hr>

            <div class="text-center">

                © 2026 School Management System |
                All Rights Reserved.

            </div>

        </div>

    </footer>

    <!-- =========================
    DARK / LIGHT MODE
    ========================== -->

    <script>

        const toggle = document.getElementById("themeToggle");

        if (toggle) {

            if (localStorage.getItem("theme") === "dark") {

                document.body.classList.add("dark-mode");

                toggle.checked = true;

            }

            toggle.addEventListener("change", function () {

                if (this.checked) {

                    document.body.classList.add("dark-mode");

                    localStorage.setItem("theme", "dark");

                } else {

                    document.body.classList.remove("dark-mode");

                    localStorage.setItem("theme", "light");

                }

            });

        }

    </script>

    <script>
        const translations = {
            en: {
                schoolName: "SHAKAMBHARI VIDYA MANDIR",
                registrationInfo: "Registration Information",
                studentName: "Student Name",
                fatherName: "Father's Name",
                business: "Business",
                motherName: "Mother's Name",
                birthAddress: "Birth & Address Details",
                dob: "Date of Birth",
                birthPlace: "Birth Place",
                city: "City",
                district: "District",
                state: "State",
                address: "Residential Address",
                pincode: "Pincode",
                medical: "Medical Information",
                bloodGroup: "Blood Group",
                identification: "Identification Mark",
                signatureSection: "Student & Parent Signature",
                studentSignature: "Student Signature",
                parentSignature: "Parent / Guardian Signature",
                declaration: "I hereby declare that all the information entered in this admission form is true and correct to the best of my knowledge.",
                submit: "Submit Admission",
                reset: "Reset Form"
            },

            hi: {
                schoolName: "शाकम्भरी विद्या मन्दिर",
                registrationInfo: "पंजीकरण विवरण",
                studentName: "विद्यार्थी का नाम",
                fatherName: "पिता का नाम",
                business: "व्यवसाय",
                motherName: "माता का नाम",
                birthAddress: "जन्म एवं पता विवरण",
                dob: "जन्म तिथि",
                birthPlace: "जन्म स्थान",
                city: "शहर",
                district: "जिला",
                state: "राज्य",
                address: "स्थायी पता",
                pincode: "पिन कोड",
                medical: "चिकित्सा संबंधी जानकारी",
                bloodGroup: "रक्त समूह",
                identification: "पहचान चिन्ह",
                signatureSection: "विद्यार्थी एवं अभिभावक के हस्ताक्षर",
                studentSignature: "विद्यार्थी के हस्ताक्षर",
                parentSignature: "अभिभावक के हस्ताक्षर",
                declaration: "मैं घोषणा करता/करती हूँ कि इस प्रवेश प्रपत्र में दी गई सभी जानकारी मेरी जानकारी के अनुसार सही एवं सत्य है।",
                submit: "प्रवेश जमा करें",
                reset: "फॉर्म रीसेट करें"
            }
        };

        function changeLanguage(lang) {

            document.querySelectorAll("[data-key]").forEach(function (el) {

                const key = el.dataset.key;

                if (translations[lang][key]) {
                    el.innerHTML = translations[lang][key];
                }

            });

        }
    </script>

    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>