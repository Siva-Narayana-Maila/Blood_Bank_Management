<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeSaver Blood Bank</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        
        /* Navbar Styling */
        .navbar { background: rgba(255, 255, 255, 0.95); box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 15px 0; }
        .navbar-brand { font-weight: 700; color: #e63946 !important; font-size: 1.5rem; }
        .nav-btn { border-radius: 50px; padding: 8px 25px; margin-left: 10px; font-weight: 500; transition: all 0.3s; }
        .btn-admin { border: 2px solid #e63946; color: #e63946; }
        .btn-admin:hover { background: #e63946; color: white; }
        .btn-user { background: #e63946; color: white; border: 2px solid #e63946; }
        .btn-user:hover { background: #d62828; border-color: #d62828; }

        /* Carousel (Slider) Styling */
        .carousel-item { height: 85vh; min-height: 500px; background: no-repeat center center scroll; background-size: cover; }
        .carousel-caption { bottom: 30%; background: rgba(0, 0, 0, 0.5); padding: 30px; border-radius: 15px; backdrop-filter: blur(5px); }
        .quote-text { font-size: 2.5rem; font-weight: 700; text-shadow: 2px 2px 4px rgba(0,0,0,0.6); }
        .sub-quote { font-size: 1.2rem; margin-top: 10px; font-style: italic; }

        /* Sections */
        .info-section { padding: 60px 0; text-align: center; }
        .card-feature { border: none; transition: transform 0.3s; padding: 30px; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .card-feature:hover { transform: translateY(-10px); }
        .icon-large { font-size: 3rem; color: #e63946; margin-bottom: 20px; }
        
        /* Footer */
        footer { background: #2c3e50; color: white; padding: 40px 0; text-align: center; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-heartbeat"></i> LifeSaver</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="signup_donor.php?role=user" class="btn nav-btn btn-user"><i class="fas fa-user"></i> Donor Login/SignUp</a>
                    </li>
                    <li class="nav-item">
                        <a href="login.php?role=admin" class="btn nav-btn btn-admin"><i class="fas fa-user-shield"></i> Admin Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>
        
        <div class="carousel-inner">
            <div class="carousel-item active" style="background-image: url('https://images.unsplash.com/photo-1615461166324-cd9b9646687c?q=80&w=1920&auto=format&fit=crop');">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="quote-text">"Be a Hero - It's in your Blood."</h1>
                    <p class="sub-quote">One donation can save up to three lives.</p>
                </div>
            </div>
            
            <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1579154204601-01588f351e67?q=80&w=1920&auto=format&fit=crop');">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="quote-text">"Tears of a mother cannot save her child. But your Blood can."</h1>
                    <p class="sub-quote">Join our community of life savers today.</p>
                </div>
            </div>

            <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1584036561566-b93a90a6b262?q=80&w=1920&auto=format&fit=crop');">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="quote-text">"Excuses never save a life, Blood donation does."</h1>
                    <p class="sub-quote">Check availability and request blood instantly.</p>
                </div>
            </div>
        </div>
        
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <div class="container info-section">
        <div class="row">
            <div class="col-md-4">
                <div class="card card-feature">
                    <i class="fas fa-hand-holding-heart icon-large"></i>
                    <h4>Become a Donor</h4>
                    <p class="text-muted">Register today and help save lives in your community.</p>
                    <a href="register_donor.php" class="btn btn-outline-danger">Register Now</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-feature">
                    <i class="fas fa-search icon-large"></i>
                    <h4>Find Blood</h4>
                    <p class="text-muted">Urgent need? Check our real-time blood stock availability.</p>
                    <a href="request_blood.php" class="btn btn-outline-danger">Search Stock</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-feature">
                    <i class="fas fa-users icon-large"></i>
                    <h4>Admin Dashboard</h4>
                    <p class="text-muted">Authorized personnel can manage stock and donor lists.</p>
                    <a href="login.php?role=admin" class="btn btn-outline-danger">Manage System</a>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p><small>Saving lives, one unit at a time.</small></p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>