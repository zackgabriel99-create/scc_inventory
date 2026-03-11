<?php
include 'connection.php';

// Handle delete action BEFORE HTML output
if(isset($_GET['delete_id'])){
    $department_id = intval($_GET['delete_id']);
    $delete_sql = "DELETE FROM department_tbl WHERE department_id = $department_id";
    $delete_query = mysqli_query($conn, $delete_sql);

    if($delete_query){
        echo "<script>alert('Department deleted successfully!');location.href='department_list.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error deleting department');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Department List</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>
<body id="page-top">
<div id="wrapper">

    <?php include 'menubar.php'; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <div class="container-fluid">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Registered Departments</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Department Name</th>
                                        <th>Description</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $count = 0;
                                $sql_query = "SELECT * FROM department_tbl";
                                $getcon = mysqli_query($conn , $sql_query);
                                while ($rows = mysqli_fetch_assoc($getcon)) {
                                    $count++;
                                ?>
                                    <tr>
                                        <td><?php echo $count; ?></td>
                                        <td><?php echo $rows['department_name']; ?></td>
                                        <td><?php echo $rows['description']; ?></td>
                                        <td>
                                            <!-- Edit button points to department_edit_list.php -->
                                            <a href="department_edit_list.php?id=<?php echo $rows['department_id']; ?>" 
                                               class="btn btn-sm btn-primary">Edit</a>
                                            <!-- Delete button -->
                                            <a href="department_list.php?delete_id=<?php echo $rows['department_id']; ?>" 
                                               onclick="return confirm('Delete this department?');" 
                                               class="btn btn-sm btn-danger">Delete</a>
                                        </td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/datatables/jquery.dataTables.min.js"></script>
<script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable();
    });
</script>
</body>
</html>
