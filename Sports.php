<?php
// Your PHP logic or database fetch goes here
$image_path = "images/table tannish 68th";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shakabhari Sports Academy Alaniyawas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="shortcut icon" href="school logo.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="school.css">
    <link rel="stylesheet" href="media.css">
</head>

<body>
    <div class="header">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="School.html"><img src="school logo.jpg" alt=""></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active1" aria-current="page" href="./School.html">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="./about.html">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="./gallery.html">Gallery</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="./Sports.php">Sports</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="./contact.html">Contact Us</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>

    <div class="container">
        <div class="pictta">
            <div class="pict">
                <img style="object-fit: cover;" src="Table Tannish S & T.jpg" alt="khel">
            </div>
            <div class="pict">
                <img style="object-fit: cover;" src="play table tannish boys group 1.jpg" alt="khel">
            </div>
            <div class="pict">
                <img src="<?php echo $image_path; ?>" alt="Italian Trulli" width="500" height="333">
            </div>
        </div>
        <div class="pictta1">
            <div class="pict">
                <img src="69th table tannish.jpg" alt="khel">
            </div>

            <div class="pict">
                <img src="tannish winner.jpg" alt="khel">
            </div>
            <div class="pict">
                <img style="object-fit: cover;" src="play table tannish boys group 2.jpg" alt="khel">
            </div>
        </div>
    </div>
    <div class="container">
        <div class="games">
            <img src="Shakabhari Sports academy.jpg" alt="ssa">
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <div class="foot">
                <a class="schlogo" href="School.html"><img src="school logo.jpg" alt=""></a>
                <div class="foter">
                    <span><i class="fa-solid fa-location-dot"></i></span>
                    <div class="add">
                        <p>Address - Sakhambhari Vidya Mandir,<br> Surajgarh Road,
                            Alaniyawas, Degana,<br> 341513, RAJ</p>
                    </div>
                </div>
                <div class="contno">
                    <span><i class="fa-solid fa-phone"></i></span>
                    <div class="mob">
                        <a href="tel:+91-8104 731 970">Contact Number: +91-8104 731 970</a>
                    </div>
                </div>
                <div class="icn">
                    <div class="followus">
                        <h3>Follow Us</h3>
                        <div class="main">
                            <div class="icon">
                                <span><a target="_blank" href="https://www.facebook.com/kamal.sharma.104925"><i
                                            class="fab fa-facebook-f"></i></a></span>
                            </div>
                            <div class="icon">
                                <span><a target="_blank" href="https://www.instagram.com/mr._kamal_kishor_sharma/"><i
                                            class="fa-brands fa-instagram"></i></a></span>
                            </div>
                            <div class="icon">
                                <span><a target="_blank"
                                        href="https://www.youtube.com/@shakambharishikshasamrajya6907/featured"><i
                                            class="fa-brands fa-youtube"></i></a></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>

    <script>
        AOS.init();
    </script>
</body>

</html>