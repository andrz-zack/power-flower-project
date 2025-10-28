<?php 
include 'config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Area - Flower Power</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="index.php"><img src="img/logo.jpg" alt="Flower Power Logo" height="58" width="200"></a>
        <div class="navbar-nav ml-auto">
            <a class="nav-link" href="logout.php">Logout</a>
        </div>
    </nav>

    <main class="main-content" style="padding-top: 100px;">
        <div class="container">
            <div class="text-center mb-5">
                <h1>Welcome back, <?php echo $user_name; ?>! 🌸</h1>
                <p class="lead">Here are your exclusive member benefits</p>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Your Profile</h5>
                            <p><strong>Name:</strong> <?php echo $user_name; ?></p>
                            <p><strong>Email:</strong> <?php echo $user_email; ?></p>
                            <p><strong>Status:</strong> <span class="text-success">Active Member</span></p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Your Benefits</h5>
                            <div class="benefit-item">
                                <h6>🎁 30% Member Discount</h6>
                                <p>Use code: <strong>MEMBER30</strong> at checkout</p>
                            </div>
                            <div class="benefit-item">
                                <h6>🚚 Free Express Delivery</h6>
                                <p>Free delivery on all orders</p>
                            </div>
                            <div class="benefit-item">
                                <h6>💝 Birthday Surprise</h6>
                                <p>Free bouquet on your birthday month</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>