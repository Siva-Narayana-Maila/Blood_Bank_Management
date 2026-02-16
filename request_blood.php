<?php include 'db_connect.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Request Blood</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="navbar">
        <h1>🩸 LifeSaver Blood Bank</h1>
        <div class="nav-links">
            <a href="dashboard.php">Home</a>
            <a href="register_donor.php">Donate</a>
            <a href="view_stock.php">Check Stock</a>
        </div>
    </div>

    <div class="container">
        <h2>🔍 Find Compatible Blood</h2>
        
        <?php
if (isset($_POST['request_unit'])) {
    $bg_to_take = $_POST['blood_group'];

    // 1. CHECK STOCK LEVEL FIRST
    $check_sql = "SELECT Quantity FROM Blood_Stock WHERE Blood_Group = '$bg_to_take'";
    $check_result = $conn->query($check_sql);
    
    if ($check_result->num_rows > 0) {
        $row = $check_result->fetch_assoc();
        $current_qty = $row['Quantity'];

        if ($current_qty > 0) {
            // 2. Only Subtract if Stock > 0
            $update_sql = "UPDATE Blood_Stock SET Quantity = Quantity - 1 WHERE Blood_Group = '$bg_to_take'";
            
            // 3. Add to Requests Table
            $log_sql = "INSERT INTO Requests (Patient_Name, Blood_Group_Required, Units_Needed, Status) 
                        VALUES ('Walk-in Patient', '$bg_to_take', 1, 'Completed')";

            if ($conn->query($update_sql) === TRUE && $conn->query($log_sql) === TRUE) {
                echo "<div class='success'>✅ <b>Success!</b> 1 Unit of $bg_to_take has been reserved.</div>";
            } else {
                echo "<div class='alert'>Error: " . $conn->error . "</div>";
            }
        } else {
            // ERROR MESSAGE IF STOCK IS 0
            echo "<div class='alert'>❌ <b>Failed!</b> Stock is already empty for $bg_to_take.</div>";
        }
    }
}
?>

        <p>Select the patient's blood group to find available donors.</p>

        <form method="POST" action="">
            <label>Patient's Blood Group:</label>
            <select name="patient_group">
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
            </select>
            <input type="submit" name="search" value="Search Availability">
        </form>

        <?php
        if (isset($_POST['search']) || isset($_POST['request_unit'])) {
            // Keep the selected group even after page reload
            $bg = isset($_POST['patient_group']) ? $_POST['patient_group'] : (isset($_POST['original_search']) ? $_POST['original_search'] : 'A+');
            
            // LOGIC: Who can give to whom?
            $compatible_groups = array();
            switch ($bg) {
                case "A+":  $compatible_groups = "'A+', 'A-', 'O+', 'O-'"; break;
                case "A-":  $compatible_groups = "'A-', 'O-'"; break;
                case "B+":  $compatible_groups = "'B+', 'B-', 'O+', 'O-'"; break;
                case "B-":  $compatible_groups = "'B-', 'O-'"; break;
                case "AB+": $compatible_groups = "'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'"; break;
                case "AB-": $compatible_groups = "'AB-', 'A-', 'B-', 'O-'"; break;
                case "O+":  $compatible_groups = "'O+', 'O-'"; break;
                case "O-":  $compatible_groups = "'O-'"; break;
            }
            
            echo "<hr><h3>Results for Patient ($bg)</h3>";
            echo "<p><i>Compatible Blood Groups: $compatible_groups</i></p>";

            $sql = "SELECT * FROM Blood_Stock WHERE Blood_Group IN ($compatible_groups) AND Quantity > 0";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                echo "<table>";
                echo "<tr><th>Blood Group</th><th>Units Available</th><th>Action</th></tr>";
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row["Blood_Group"] . "</td>";
                    echo "<td>" . $row["Quantity"] . "</td>";
                    
                    // --- THIS IS THE KEY CHANGE ---
                    // We wrap the button in a mini-form to send the data
                    echo "<td>
                            <form method='POST' style='margin:0;'>
                                <input type='hidden' name='patient_group' value='$bg'> <input type='hidden' name='blood_group' value='" . $row["Blood_Group"] . "'>
                                <input type='submit' name='request_unit' value='Request Unit' 
                                       style='background:green; color:white; padding:5px 10px; border:none; border-radius:3px; cursor:pointer; width:auto; margin-top:0;'>
                            </form>
                          </td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<div class='alert'>❌ No compatible blood stock found!</div>";
            }
        }
        ?>
    </div>
</body>
</html>