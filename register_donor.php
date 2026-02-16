<?php include 'db_connect.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register Donor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="navbar">
        <h1>🩸 LifeSaver Blood Bank</h1>
        <div class="nav-links">
            <a href="dashboard.php">Home</a>
            <a href="view_stock.php">Check Stock</a>
        </div>
    </div>

    <div class="container">
        <h2 style="border-bottom: 2px solid var(--primary-color); padding-bottom: 10px;">New Donor Registration</h2>

        <?php
        if (isset($_POST['submit'])) {
            $name = $_POST['name'];
            $group = $_POST['group'];
            $age = $_POST['age'];
            $phone = $_POST['phone'];
            $date = date("Y-m-d");

            $sql = "INSERT INTO Donors (Name, Blood_Group, Age, Contact, Last_Donation_Date) 
                    VALUES ('$name', '$group', '$age', '$phone', '$date')";

            if ($conn->query($sql) === TRUE) {
                echo "<div class='success'>✅ <b>Success!</b> Donor registered. Inventory updated automatically.</div>";
            } else {
                echo "<div class='alert'>Error: " . $conn->error . "</div>";
            }
        }
        ?>

        <form method="POST" action="">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter full name" required>

            <div style="display: flex; gap: 20px;">
                <div style="flex: 1;">
                    <label>Blood Group</label>
                    <select name="group">
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                    </select>
                </div>
                <div style="flex: 1;">
                    <label>Age</label>
                    <input type="number" name="age" placeholder="18+" required>
                </div>
            </div>

            <label>Contact Number</label>
            <input type="text" name="phone" placeholder="Mobile Number" required>

            <input type="submit" name="submit" value="Register Donor">
        </form>
    </div>

</body>
</html>