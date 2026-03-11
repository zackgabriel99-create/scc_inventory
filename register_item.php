<?php
include 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Register Item</title>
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
                                            <h1 class="h4 text-gray-900 mb-4">Register Item</h1>
                                        </div>
                                        <form class="user" method="POST">
                                            <div class="form-group row">
                                                <div class="col-sm-6 mb-3 mb-sm-0">
                                                    <input type="text" class="form-control form-control-user"
                                                        placeholder="Item ID" name="textitem_id" required>
                                                </div>
                                                <div class="col-sm-6">
                                                    <input type="text" class="form-control form-control-user"
                                                        placeholder="Item Name" name="txtitem_name" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <input type="text" class="form-control form-control-user"
                                                    placeholder="Item Description" name="txtitem_description" required>
                                            </div>
                                            <div class="form-group">
                                                <input type="number" class="form-control form-control-user"
                                                    placeholder="Quantity" name="txtquantity" required>
                                            </div>
                                            <div class="form-group">
                                                <input type="text" class="form-control form-control-user"
                                                    placeholder="Item Type" name="txtitem_type" required>
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-sm-6 mb-3 mb-sm-0">
                                                    <select name="txtdepartment" class="form-control" required>
                                                        <option value="" disabled selected>Select Department</option>
                                                        <?php
                                                        $sql_query = "SELECT * FROM department_tbl";
                                                        $getcon = mysqli_query($conn , $sql_query);
                                                        while ($rowss = mysqli_fetch_assoc($getcon)) {
                                                            echo '<option value="'.$rowss['department_id'].'">'.$rowss['department_name'].'</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-sm-6">
                                                    <input type="date" class="form-control form-control-user"
                                                        placeholder="Date Register" name="txtdate_register" required>
                                                </div>
                                            </div>
                                            <button name="register_btn" class="btn btn-primary btn-user btn-block">
                                                Register Item
                                            </button>
                                        </form>
                                    </div>
                                </div>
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

<?php
if(isset($_POST['register_btn'])){
    $item_id = $_POST['textitem_id'];
    $item_name = $_POST['txtitem_name'];
    $item_description = $_POST['txtitem_description'];
    $item_quantity = $_POST['txtquantity'];
    $item_type = $_POST['txtitem_type'];
    $department_id = $_POST['txtdepartment']; 
    $dateregister = $_POST['txtdate_register'];

    $data = "INSERT INTO item_tbl 
             (item_id, item_name, item_description, quantity, item_type, department, date_register)
             VALUES ('$item_id','$item_name','$item_description','$item_quantity','$item_type','$department_id','$dateregister')";
    $getdata = mysqli_query($conn , $data);

    if ($getdata == true) {
        echo "<script>alert('Successfully Registered!');location.href = 'item_list.php';</script>";
    } else {
        echo "<script>alert('Error registering item');</script>";
    }
}
?>
