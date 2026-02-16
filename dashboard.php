<?php 
session_start();
include 'db_connect.php'; 
// Security Check: If not logged in, go to login page
if(!isset($_SESSION['user'])){ header("location:index.php"); exit(); }

include 'header.php'; 

// Fetch Counts
$donor_count = $conn->query("SELECT count(*) as total FROM Donors")->fetch_assoc()['total'];
$stock_count = $conn->query("SELECT sum(Quantity) as total FROM Blood_Stock")->fetch_assoc()['total'];
$request_count = $conn->query("SELECT count(*) as total FROM Requests")->fetch_assoc()['total'];
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Welcome, Admin! 👋</h2>
        <p class="text-muted">Here is your blood bank's daily overview.</p>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card card-custom bg-primary text-white p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Total Donors</h5>
                    <h2 class="fw-bold mb-0"><?php echo $donor_count; ?></h2>
                </div>
                <div class="icon-box"><i class="fas fa-users"></i></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card card-custom bg-danger text-white p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Blood Units in Stock</h5>
                    <h2 class="fw-bold mb-0"><?php echo $stock_count; ?></h2>
                </div>
                <div class="icon-box"><i class="fas fa-burn"></i></div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom bg-success text-white p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Total Requests</h5>
                    <h2 class="fw-bold mb-0"><?php echo $request_count; ?></h2>
                </div>
                <div class="icon-box"><i class="fas fa-notes-medical"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="card card-custom p-4 bg-white">
    <h4><i class="fas fa-chart-pie me-2"></i> Current Stock Levels</h4>
    <hr>
    <div class="row">
    <?php
    $stock = $conn->query("SELECT * FROM Blood_Stock");
    while($row = $stock->fetch_assoc()){
        // Color logic: Red if low, Green if high
        $color = ($row['Quantity'] < 3) ? 'danger' : 'success';
        echo "<div class='col-md-3 mb-3'>
                <div class='border rounded p-3 text-center'>
                    <h5 class='text-muted'>{$row['Blood_Group']}</h5>
                    <h3 class='text-$color fw-bold'>{$row['Quantity']} <small class='fs-6'>Units</small></h3>
                </div>
              </div>";
    }
    ?>
    </div>
</div>

</div> </div> </body>
</html>