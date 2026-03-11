<?php
session_start();
include 'connection.php';

if(isset($_POST['register_btn'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Hash password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO admin_tbl (name, position, username, password) 
            VALUES ('$name', '$position', '$username', '$hashed_password')";
    $result = mysqli_query($conn, $sql);

    if($result){
        echo "<script>alert('Registration successful! Please login.');location.href='index.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error: Could not register user.');location.href='register.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Register - SCC Inventory System</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-primary">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-6 col-md-9">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-5">
                    <div class="text-center">
                        <h1 class="h4 text-gray-900 mb-4">Create an Account</h1>
                    </div>
                    <form class="user" method="POST">
                        <div class="form-group">
                            <input type="text" class="form-control form-control-user" 
                                   name="name" placeholder="Full Name" required>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control form-control-user" 
                                   name="position" placeholder="Position" required>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control form-control-user" 
                                   name="username" placeholder="Username" required>
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control form-control-user" 
                                   name="password" placeholder="Password" required>
                        </div>
                        <button type="submit" name="register_btn" class="btn btn-primary btn-user btn-block">
                            Register
                        </button>
                        <hr>
                        <a href="index.php" class="btn btn-secondary btn-user btn-block">
                            Back to Login
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>
</body>
</html>
