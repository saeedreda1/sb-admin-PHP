<?php
session_start();
include 'include/header.php';
include 'include/db.php';
?>

<link rel="stylesheet" href="css/auth-style.css">


<?php
$message = "";

if (isset($_POST['register'])) {

    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $fullname = $firstname . " " . $lastname;
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $repassword = $_POST['repassword'];

    if ($password == $repassword) {

        $check = "SELECT * FROM users WHERE email='$email'";
        $result = $conn->query($check);

        if ($result->num_rows > 0) {

            $message = "<div class='alert alert-danger'>
                This email is already registered.
            </div>";

        } else {

            $sql = "INSERT INTO users(fullname,email,password)
                    VALUES('$fullname','$email','$hashed_password')";

            if ($conn->query($sql)) {
                $_SESSION['fullname'] = $fullname;
                $_SESSION['email'] = $email;
                header("Location: dashboard.php");
                exit();

            } else {

                $message = "<div class='alert alert-danger'>
                    Error while registering.
                </div>";

            }
        }

    } else {

        $message = "<div class='alert alert-danger'>
            Passwords do not match.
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
                <h2>Create Account</h2>

                <p>
                    Create your account and get started.
                    Fill in your information to continue.
                </p>
            </div>

            <div class="auth-decoration">
                <i class="fas fa-user-plus"></i>
            </div>

        </div>

        <!-- Right Side -->
        <div class="auth-right">

            <div class="login-header">
                <h1>Sign Up</h1>
                <p>Create a new account to get started</p>
            </div>

            <!-- Registration Message -->
            <?php echo $message; ?>

            <form class="auth-form" method="POST">

                <!-- First Name & Last Name -->
                <div class="row">

                    <div class="col-md-6">

                        <div class="input-group-custom">

                            <i class="fas fa-user"></i>

                            <input
                                type="text"
                                name="firstname"
                                placeholder="First Name"
                                required
                            >

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="input-group-custom">

                            <i class="fas fa-user"></i>

                            <input
                                type="text"
                                name="lastname"
                                placeholder="Last Name"
                                required
                            >

                        </div>

                    </div>

                </div>

                <!-- Email -->
                <div class="input-group-custom">

                    <i class="fas fa-envelope"></i>

                    <input
                        type="email"
                        name="email"
                        placeholder="Email Address"
                        required
                    >

                </div>

                <!-- Password -->
                <div class="input-group-custom">

                    <i class="fas fa-lock"></i>

                    <input
                        type="password"
                        name="password"
                        placeholder="Password"
                        required
                    >

                </div>

                <!-- Repeat Password -->
                <div class="input-group-custom">

                    <i class="fas fa-lock"></i>

                    <input
                        type="password"
                        name="repassword"
                        placeholder="Repeat Password"
                        required
                    >

                </div>

                <!-- Register Button -->
                <button
                    type="submit"
                    name="register"
                    class="auth-submit"
                >
                    Create Account
                    <i class="fas fa-arrow-right"></i>
                </button>

            </form>

            <div class="divider">
                <span>OR</span>
            </div>

            <!-- Social Buttons -->
            <div class="social-buttons">

                <a href="index.php" class="social-btn google">
                    <i class="fab fa-google"></i>
                    Sign up with Google
                </a>

                <a href="index.php" class="social-btn facebook">
                    <i class="fab fa-facebook-f"></i>
                    Sign up with Facebook
                </a>

            </div>

            <div class="register-link">

                Already have an account?

                <a href="login.php">
                    Sign In
                </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
<?php include 'include/scripts.php';?>

</body>

</html>