<?php
include 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Register Department</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">

<div id="wrapper">

    <!-- Sidebar -->
    <?php include 'menubar.php'; ?>
    <!-- End of Sidebar -->

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <div class="container-fluid">

                <!-- Register Department Card -->
                <div class="container">
                    <div class="card o-hidden border-0 shadow-lg my-5">
                        <div class="card-body p-0">
                            <div class="row">
                                <!-- Left side with logo -->
                                <div class="col-lg-5 d-flex align-items-center justify-content-center bg-light">
                                    <img src="img/scc-logo1.png" alt="Logo" width="400" height="400" style="border-radius:50%;">
                                </div>

                                <!-- Right side with form -->
                                <div class="col-lg-7">
                                    <div class="p-5">
                                        <div class="text-center">
                                            <h1 class="h4 text-gray-900 mb-4">Register Department</h1>
                                        </div>
                                        <form class="user" method="POST">
                                            <div class="form-group">
                                                <input type="text" class="form-control form-control-user"
                                                    placeholder="Department Name" name="txtdepartment" required>
                                            </div>
                                            <div class="form-group">
                                                <input type="text" class="form-control form-control-user"
                                                    placeholder="Description" name="txtdescription" required>
                                            </div>
                                            <button name="register_btn" class="btn btn-primary btn-user btn-block">
                                                Register Department
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- /.container-fluid -->
        </div> <!-- End of Content -->
    </div> <!-- End of Content Wrapper -->

</div> <!-- End of Page Wrapper -->

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>
</body>
</html>

<?php
if(isset($_POST['register_btn'])){
    $description = $_POST['txtdescription'];
    $department = $_POST['txtdepartment'];

    $data = "INSERT INTO department_tbl (description, department_name) VALUES ('$description','$department')";
    $getdata = mysqli_query($conn , $data);

    if ($getdata == true) {
        echo "<script>alert('Successfully Registered!');location.href = 'department_list.php';</script>";
    } else {
        echo "<script>alert('Error registering department');</script>";
    }
}
?>
