<?php
session_start();
include "../db/config.php";

if (isset($_POST['register'])) {

    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = md5($_POST['password']);

    // Check if email exists
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $error = "Email already registered";
    } else {
        mysqli_query($conn,
            "INSERT INTO users (name, email, password, role)
             VALUES ('$name', '$email', '$pass', 'client')"
        );

        header("Location: login.php?registered=1");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-5">

<h3 class="text-center mb-4">Create Account</h3>

<?php if (!empty($error)) { ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php } ?>

<form method="POST">
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <button type="submit" name="register" class="btn btn-success w-100">
        Register
    </button>
</form>

<p class="text-center mt-3">
    Already have an account?
    <a href="login.php">Login</a>
</p>

</div>
</div>
</div>
</body>
</html>
