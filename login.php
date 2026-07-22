<?php
session_start();

include 'include/header.php';
include 'include/db.php';

$message = "";
?>

<link rel="stylesheet" href="css/auth-style.css">

<?php

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND PASSWORD = 'password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {

            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['email'] = $row['email'];

            header("Location: dashboard.php");
            exit();

        } else {

            $message = "<div class='alert alert-danger text-center'>
                Invalid Email or Password
            </div>";

        }

    } else {

        $message = "<div class='alert alert-danger text-center'>
            Invalid Email or Password
        </div>";

    }

}

?>

<body class="auth-page">
<div class="auth-container">

    <div class="auth-card">

        <!-- Left Side -->
        <div class="auth-left">

            <div class="brand">
                <i class="fas fa-layer-group"></i>
                <span>SB Admin 2</span>
            </div>

            <div class="welcome-content">
                <h2>Welcome Back!</h2>
                <p>
                    Welcome back! Please login to your account
                    and continue where you left off
                </p>
            </div>

            <div class="auth-decoration">
                <i class="fas fa-user-graduate"></i>
            </div>

        </div>

        <!-- Right Side -->
        <div class="auth-right">

            <div class="login-header">
                <h1>Sign In</h1>
                <p>Enter your account details to continue</p>
            </div>

            <?php echo $message; ?>

            <form class="auth-form" method="POST">

                <div class="input-group-custom">

                    <i class="fas fa-envelope"></i>

                    <input
                        type="email"
                        name="email"
                        placeholder="Email Address"
                        required
                    >

                </div>

                <div class="input-group-custom">

                    <i class="fas fa-lock"></i>

                    <input
                        type="password"
                        name="password"
                        placeholder="Password"
                        required
                    >

                </div>

                <div class="auth-options">

                    <label>
                        <input type="checkbox">
                        Remember Me
                    </label>

                    <a href="forgot-password.php">
                        Forgot Password?
                    </a>

                </div>

                <button
                    type="submit"
                    name="login"
                    class="auth-submit"
                >
                    Login
                    <i class="fas fa-arrow-right"></i>
                </button>

            </form>

            <div class="divider">
                <span>OR</span>
            </div>

            <div class="social-buttons">

                <a href="index.php" class="social-btn google">
                    <i class="fab fa-google"></i>
                    Continue with Google
                </a>

                <a href="index.php" class="social-btn facebook">
                    <i class="fab fa-facebook-f"></i>
                    Continue with Facebook
                </a>

            </div>

            <div class="register-link">

                Don't have an account?

                <a href="register.php">
                    Create an Account
                </a>

            </div>

        </div>

    </div>

</div>

    <!-- Bootstrap core JavaScript-->
    <?php include 'include/scripts.php';?>

</body>

</html>