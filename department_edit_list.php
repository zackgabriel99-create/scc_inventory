<?php
include 'connection.php';

// Get department data by ID
if (!isset($_GET['id'])) {
    die("No department ID provided.");
}
$department_id = intval($_GET['id']);
$sql = "SELECT * FROM department_tbl WHERE department_id = $department_id";
$getcon = mysqli_query($conn, $sql);

if(!$getcon || mysqli_num_rows($getcon) == 0){
    die("Department not found.");
}

$rows = mysqli_fetch_assoc($getcon);

// Update logic
if(isset($_POST['update_btn'])){
    $department_name = $_POST['department_name'];
    $description = $_POST['description'];

    $update_sql = "UPDATE department_tbl 
                   SET department_name = '$department_name', description = '$description' 
                   WHERE department_id = '$department_id'";
    $update_query = mysqli_query($conn, $update_sql);

    if($update_query){
        echo "<script>alert('Department updated successfully!');location.href='department_list.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error updating department');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Department</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">
<div id="wrapper">

    <?php include 'menubar.php'; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <div class="container-fluid">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-4">
                        <h2 class="text-center mb-4">Edit Department</h2>
                        <form method="POST">
                            <div class="form-group">
                                <label>Department Name</label>
                                <input type="text" name="department_name" class="form-control" 
                                       value="<?php echo htmlspecialchars($rows['department_name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <input type="text" name="description" class="form-control" 
                                       value="<?php echo htmlspecialchars($rows['description']); ?>" required>
                            </div>
                            <button type="submit" name="update_btn" class="btn btn-primary">Update</button>
                            <a href="department_list.php" class="btn btn-secondary">Cancel</a>
                        </form>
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
