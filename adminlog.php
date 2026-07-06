<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | School Management System</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            font-family: Arial, Helvetica, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .2);
            overflow: hidden;
        }

        .login-header {
            background: #0d6efd;
            color: #fff;
            text-align: center;
            padding: 25px;
        }

        .login-header i {
            font-size: 60px;
        }

        .login-header h3 {
            margin-top: 10px;
            font-weight: bold;
        }

        .login-body {
            padding: 30px;
        }

        .form-control {
            height: 50px;
            border-radius: 10px;
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
        }

        .btn-login {
            height: 50px;
            font-size: 18px;
            border-radius: 10px;
        }

        .forgot {
            text-decoration: none;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            color: #777;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="login-header">
            <a href="school.html"><img width="70" height="50" src="Images/logo.png" alt="logo"></a>
            <h3>Admin Login</h3>
            <p>School Management System</p>
        </div>

        <div class="login-body">

            <form action="check_login.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>
                        <input type="text" name="username" class="form-control" placeholder="Enter Username" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input type="password" name="password" id="password" class="form-control"
                            placeholder="Enter Password" required>

                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                            <i class="bi bi-eye" id="eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between mb-3">

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember">

                        <label class="form-check-label" for="remember">
                            Remember Me
                        </label>
                    </div>

                    <a href="#" class="forgot">
                        Forgot Password?
                    </a>

                </div>

                <button type="submit" class="btn btn-primary w-100 btn-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Login
                </button>

            </form>

            <div class="footer">
                © 2026 School Management System
            </div>

        </div>

    </div>

    <script>
        function togglePassword() {

            var password = document.getElementById("password");
            var eye = document.getElementById("eye");

            if (password.type === "password") {
                password.type = "text";
                eye.classList.remove("bi-eye");
                eye.classList.add("bi-eye-slash");
            } else {
                password.type = "password";
                eye.classList.remove("bi-eye-slash");
                eye.classList.add("bi-eye");
            }
        }
    </script>

</body>

</html>