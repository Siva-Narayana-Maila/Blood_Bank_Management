<?php include 'db_connect.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Blood Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="navbar">
        <h1>🩸 LifeSaver Blood Bank</h1>
        <div class="nav-links">
            <a href="dashboard.php">Home</a>
            <a href="register_donor.php">Donate</a>
        </div>
    </div>

    <div class="container">
        <h2>Live Blood Inventory</h2>
        <p>Real-time updates from donor registration.</p>

        <table>
            <thead>
                <tr>
                    <th>Blood Group</th>
                    <th>Units Available</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM Blood_Stock";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $qty = $row["Quantity"];
                        $status = ($qty > 0) ? "<span style='color:green; font-weight:bold;'>Available</span>" : "<span style='color:red; font-weight:bold;'>Out of Stock</span>";
                        
                        echo "<tr>";
                        echo "<td>" . $row["Blood_Group"] . "</td>";
                        echo "<td>" . $qty . " Units</td>";
                        echo "<td>" . $status . "</td>";
                        echo "</tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>