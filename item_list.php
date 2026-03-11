
<?php
include 'connection.php';

// Handle delete action BEFORE HTML output
if(isset($_GET['delete_id'])){
    $item_id = intval($_GET['delete_id']);
    $delete_data = "DELETE FROM item_tbl WHERE item_id = $item_id";
    $deleted_data = mysqli_query($conn, $delete_data);

    if ($deleted_data) {
        echo "<script>alert('Successfully Deleted!');location.href='item_list.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error deleting item');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Item List</title>

    <!-- Custom fonts -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">

    <!-- Sidebar -->
    <?php include 'menubar.php'; ?>
    <!-- End of Sidebar -->

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <div class="container-fluid">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Registered Items</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Item Id</th>
                                        <th>Item Name</th>
                                        <th>Item Description</th>
                                        <th>Quantity</th>
                                        <th>Item Type</th>
                                        <th>Department</th>
                                        <th>Date Register</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $count = 0;
                                $sql_query = "SELECT * FROM item_tbl";
                                $getcon = mysqli_query($conn , $sql_query);
                                while ($rows = mysqli_fetch_assoc($getcon)) {
                                    $count++;
                                ?>
                                    <tr>
                                        <td><?php echo $count; ?></td>
                                        <td><?php echo $rows['item_id']; ?></td>
                                        <td><?php echo $rows['item_name']; ?></td>
                                        <td><?php echo $rows['item_description']; ?></td>
                                        <td><?php echo $rows['quantity']; ?></td>
                                        <td><?php echo $rows['item_type']; ?></td>
                                        <td><?php echo $rows['department']; ?></td>
                                        <td><?php echo $rows['date_register']; ?></td>
                                        <td>
                                            <!-- Edit button -->
                                            <a href="item_list_Editing.php?id=<?php echo $rows['item_id']; ?>" 
                                               class="btn btn-sm btn-primary">Edit</a>
                                            <!-- Delete button -->
                                            <a href="item_list.php?delete_id=<?php echo $rows['item_id']; ?>" 
                                               onclick="return confirm('Do you want to delete this item?');" 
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

<!-- Scripts -->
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
