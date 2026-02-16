<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeSaver Blood Bank</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: white; }
        .sidebar a { color: #bdc3c7; text-decoration: none; display: block; padding: 10px 20px; }
        .sidebar a:hover, .sidebar a.active { background: #e74c3c; color: white; border-radius: 5px; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.2s; }
        .card-custom:hover { transform: translateY(-5px); }
        .icon-box { font-size: 2rem; opacity: 0.8; }
    </style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar p-3" style="width: 250px;">
        <h3 class="text-center mb-4"><i class="fas fa-heartbeat text-danger"></i> LifeSaver</h3>
        <a href="dashboard.php" class="mb-2"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
        <a href="register_donor.php" class="mb-2"><i class="fas fa-user-plus me-2"></i> Add Donor</a>
        <a href="view_stock.php" class="mb-2"><i class="fas fa-burn me-2"></i> Blood Stock</a>
        <a href="request_blood.php" class="mb-2"><i class="fas fa-hand-holding-medical me-2"></i> Request Blood</a>
        <hr>
        <a href="index.php" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>
    
    <div class="container-fluid p-4">