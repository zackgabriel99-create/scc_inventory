<?php
session_start();
include 'connection.php';

if(isset($_POST['login_btn'])){
    $username = trim($_POST['txtuser']);
    $password = trim($_POST['txtpass']);

    // Prepared statement for security
    $stmt = $conn->prepare("SELECT * FROM admin_tbl WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result && $result->num_rows > 0){
        $row = $result->fetch_assoc();

        // Verify password securely
        if(password_verify($password, $row['password'])){
            $_SESSION['id'] = $row['a_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['position'] = $row['position'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Wrong password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>SCC Inventory System - Login</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-primary">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <div class="row">
                        <!-- Left side logo -->
                        <div class="col-lg-5 d-flex align-items-center justify-content-center bg-light">
                                    <img src="img/scc-logo1.png" alt="Logo" width="400" height="400" style="border-radius:50%;">
                                </div>
                        <!-- Right side form -->
                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-4">LOG IN</h1>
                                </div>
                                <?php if(!empty($error)): ?>
                                    <div class="alert alert-danger text-center"><?php echo $error; ?></div>
                                <?php endif; ?>
                                <form method="POST" class="user">
                                    <div class="form-group">
                                        <input type="text" class="form-control form-control-user" 
                                               name="txtuser" placeholder="Enter Username..." required>
                                    </div>
                                    <div class="form-group">
                                        <input type="password" class="form-control form-control-user"
                                               name="txtpass" placeholder="Password" required>
                                    </div>
                                    <button class="btn btn-primary btn-user btn-block" name="login_btn">
                                        Login
                                    </button>
                                    <hr>
                                    <a href="register.php" class="btn btn-secondary btn-user btn-block">
                                        Register
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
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
