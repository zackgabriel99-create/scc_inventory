<?php
// Include your database connection
include 'connection.php';

// --- Total Registered Items ---
$sql = "SELECT COUNT(*) AS total_items FROM item_tbl";
$result = $conn->query($sql) or die("Items query failed: " . $conn->error);
$row = $result->fetch_assoc();
$totalItems = $row['total_items'] ?? 0;

// --- Total Registered Departments ---
$sql = "SELECT COUNT(*) AS total_departments FROM department_tbl";
$result = $conn->query($sql) or die("Departments query failed: " . $conn->error);
$row = $result->fetch_assoc();
$totalDepartments = $row['total_departments'] ?? 0;

// --- Total Quantity of Items ---
$sql = "SELECT SUM(quantity) AS total_quantity FROM item_tbl";
$result = $conn->query($sql) or die("Quantity query failed: " . $conn->error);
$row = $result->fetch_assoc();
$totalQuantity = $row['total_quantity'] ?? 0;

// --- Total Item Types ---
$sql = "SELECT COUNT(DISTINCT item_type) AS total_types FROM item_tbl";
$result = $conn->query($sql) or die("Item types query failed: " . $conn->error);
$row = $result->fetch_assoc();
$totalTypes = $row['total_types'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">

    <div id="wrapper">
        <?php include 'menubar.php'; ?>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include 'header.php'; ?>

                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

                    <div class="row">

                        <!-- Total Registered Items -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Registered Items</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php echo $totalItems; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Registered Departments -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Total Registered Departments</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php echo $totalDepartments; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Quantity of Items -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Total Quantity of Items</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php echo $totalQuantity; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Item Types -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Total Item Types</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php echo $totalTypes; ?>
                                    </div>
                                </div>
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
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
</body>
</html>
