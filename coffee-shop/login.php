<?php
session_start();
include "db/config.php";

$error = "";
$success = "";

// ================= REGISTER LOGIC =================
if (isset($_POST['register'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    $role     = 'client';

    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Email already registered!";
    } else {
        mysqli_query($conn,
            "INSERT INTO users (name, email, password, role)
             VALUES ('$name', '$email', '$password', '$role')"
        );
        
        // Auto Login
        $_SESSION['user_id'] = mysqli_insert_id($conn);
        $_SESSION['email']   = $email;
        $_SESSION['role']    = 'client';

        header("Location: src/index.html");
        exit();
    }
}

// ================= LOGIN LOGIC =================
if (isset($_POST['login'])) {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email']   = $user['email'];
        $_SESSION['role']    = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: src/index.html");
        }
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cozy Cup | Login & Signup</title>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/login_style.css">
</head>

<body>
    
    <!-- ERROR ALERT -->
    <?php if(!empty($error)): ?>
        <div style="background: rgba(220, 53, 69, 0.9); color: white; padding: 10px 20px; border-radius: 5px; margin-bottom: 20px; z-index: 10;">
            <i class="fa-solid fa-circle-exclamation"></i> <?= $error ?>
        </div>
    <?php endif; ?>

    <div class="auth-wrapper">
        <div class="background-shape"></div>
        <div class="secondary-shape"></div>
        
        <!-- LOGIN PANEL -->
        <div class="credentials-panel signin">
            <h2 class="slide-element">Login</h2>
            <form method="POST">
                <div class="field-wrapper slide-element">
                    <input type="email" name="email" required>
                    <label for="">Email</label>
                    <i class="fa-solid fa-envelope"></i>
                </div>

                <div class="field-wrapper slide-element">
                    <input type="password" name="password" required>
                    <label for="">Password</label>
                    <i class="fa-solid fa-lock"></i>
                </div>

                <div class="field-wrapper slide-element">
                    <button class="submit-button" type="submit" name="login">Login</button>
                </div>

                <div class="switch-link slide-element">
                    <p>Don't have an account? <br> <a href="#" class="register-trigger">Sign Up</a></p>
                </div>
            </form>
        </div>

        <div class="welcome-section signin">
            <h2 class="slide-element">Start Your Day!</h2>
            <p class="slide-element">Brewing happiness, one cup at a time.</p>
        </div>

        <!-- REGISTER PANEL -->
        <div class="credentials-panel signup">
            <h2 class="slide-element">Register</h2>
            <form method="POST">
                <div class="field-wrapper slide-element">
                    <input type="text" name="name" required>
                    <label for="">Username</label>
                    <i class="fa-solid fa-user"></i>
                </div>

                <div class="field-wrapper slide-element">
                    <input type="email" name="email" required>
                    <label for="">Email</label>
                    <i class="fa-solid fa-envelope"></i>
                </div>

                <div class="field-wrapper slide-element">
                    <input type="password" name="password" required>
                    <label for="">Password</label>
                    <i class="fa-solid fa-lock"></i>
                </div>

                <div class="field-wrapper slide-element">
                    <button class="submit-button" type="submit" name="register">Register</button>
                </div>

                <div class="switch-link slide-element">
                    <p>Already have an account? <br> <a href="#" class="login-trigger">Sign In</a></p>
                </div>
            </form>
        </div>

        <div class="welcome-section signup">
            <h2 class="slide-element">Join Us!</h2>
            <p class="slide-element">Experience the premium taste of Cozy Cup.</p>
        </div>

    </div>
    <div class="footer">
        <p>Made with ❤️ by <a href="#" target="_blank">Cozy Cup Team</a></p>
    </div>

    <script src="js/login_script.js"></script>
</body>
</html>
