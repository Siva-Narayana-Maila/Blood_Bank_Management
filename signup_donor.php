<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Join as a Donor | LifeSaver</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; font-family: 'Poppins', sans-serif; }
        .signup-container { max-width: 900px; margin: 80px auto; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .signup-info { background: #e63946; color: white; padding: 40px; display: flex; flex-direction: column; justify-content: center; }
        .signup-form { padding: 40px; }
        .btn-submit { background: #e63946; color: white; border: none; border-radius: 50px; padding: 12px 30px; font-weight: 600; }
        .btn-submit:hover { background: #d62828; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="signup-container row">
        <div class="col-md-5 signup-info">
            <h2 class="fw-bold mb-4">Why Donate?</h2>
            <ul class="list-unstyled">
                <li class="mb-3"><i class="fas fa-check-circle me-2"></i> Save up to 3 lives with one bag.</li>
                <li class="mb-3"><i class="fas fa-check-circle me-2"></i> Free health check-up.</li>
                <li class="mb-3"><i class="fas fa-check-circle me-2"></i> It's a noble cause for humanity.</li>
            </ul>
            <div class="mt-4">
                <img src="https://cdn-icons-png.flaticon.com/512/822/822118.png" width="100" alt="Blood drop">
            </div>
        </div>

        <div class="col-md-7 signup-form">
            <h3 class="mb-4 fw-bold text-dark">Donor Registration</h3>
            
            <?php
            if (isset($_POST['register'])) {
                include 'db_connect.php';
                $name = $_POST['name'];
                $bg = $_POST['blood_group'];
                $age = $_POST['age'];
                $phone = $_POST['phone'];
                
                $sql = "INSERT INTO Donors (Name, Blood_Group, Age, Contact, Last_Donation_Date) 
                        VALUES ('$name', '$bg', '$age', '$phone', CURDATE())";
                
                if ($conn->query($sql) === TRUE) {
                    echo "<div class='alert alert-success'>🎉 Registration Successful! Thank you for your kindness.</div>";
                } else {
                    echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
                }
            }
            ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Blood Group</label>
                        <select name="blood_group" class="form-select" required>
                            <option value="">Select...</option>
                            <option value="A+">A+</option><option value="A-">A-</option>
                            <option value="B+">B+</option><option value="B-">B-</option>
                            <option value="O+">O+</option><option value="O-">O-</option>
                            <option value="AB+">AB+</option><option value="AB-">AB-</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Age</label>
                        <input type="number" name="age" class="form-control" min="18" max="65" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" placeholder="+91 XXXX XXX XXX" required>
                </div>
                <div class="d-grid">
                    <button type="submit" name="register" class="btn btn-submit">Register as Donor</button>
                </div>
                <p class="text-center mt-3 small text-muted">Already a donor? <a href="login.php" class="text-danger">Login here</a></p>
                <div class="text-center mt-2">
                    <a href="index.php" class="text-muted small">← Back to Home</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>