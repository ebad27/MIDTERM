<?php
session_start();
include 'db.php';

define('ADMIN_EMAIL', 'admin@123.com');
define('ADMIN_PASSWORD', 'admin123');

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];


    if ($email === ADMIN_EMAIL && $password === ADMIN_PASSWORD) {
        $_SESSION['email'] = $email;
        $_SESSION['role'] = 'admin';
        header("Location: welcome.php");
        exit();
    } else {

        $sql = "SELECT * FROM members WHERE email='$email' AND password='$password'";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) == 1) {
            $_SESSION['email'] = $email;
            $_SESSION['role'] = 'member';
            header("Location: welcome.php");
            exit();
        } else {
            $message = "Invalid credentials.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gym Management System</title>
    <link rel="stylesheet" href="assets/css/fitness-theme.css">
</head>

<body>
    <header>
        <div class="container">
            <h1><a href="index.php">Gym Management System</a></h1>
        </div>
    </header>

    <section class="login-section">
        <div class="container">
            <div class="ft-auth-container">
                <div class="ft-auth-panel login">
                    <h2>Log In</h2>
                    <?php if ($message): ?>
                        <div class="alert alert-error"><?php echo $message; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required>
                        </div>

                        <div style="margin-bottom: 1rem;">
                            <a href="#" class="ft-link">Forgot Password?</a>
                        </div>

                        <button type="submit" class="btn btn-primary btn-full">Login</button>
                    </form>

                    <p class="signup-link">Don't have an account? <a href="signup.php">Sign up here</a></p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Gym Management System. All rights reserved.</p>
        </div>
    </footer>
    <script defer src="assets/js/fitness-theme.js"></script>
</body>

</html>