<?php
session_start(); 

$error_message = '';
if (isset($_SESSION['error'])) {
    $error_message = $_SESSION['error'];
    unset($_SESSION['error']); 
}

$success_message = '';
if (isset($_SESSION['success'])) {
    $success_message = $_SESSION['success'];
    unset($_SESSION['success']); 
}

if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    header("Location: logout.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="badge.png"> 
    <style>
        body {
            background: rgba(151, 144, 243, 0.7);
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            align-items: center;
            margin: auto;
            margin-top: 100px;
        }
        .login-container h3 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
            border-color: #0d6efd;
        }
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
            width: 100%;
            padding: 10px;
            font-size: 1.1rem;
            border-radius: 5px;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }
        .alert {
            margin-bottom: 15px;
        }
        .header{
            margin-top:0px;
            text-align:center;
            width: 100%;
            background-color: white;
            height: 100px;
            margin:0px;
            padding: 20px;
        }
        .header p {
            font-weight: bold;
            
            font-size:50px;
            font-family: times;
            color: #333;
        }
    </style>


</head>
<body>
                <div class="header">

            <img src="includes/KAB logo.jpg" alt="KAB logo" style="width: 100px; float: left;">
            <p> KAB IT INVENTORY SYSTEM</p>
    </div>

    <div class="login-container">

        <h3 style="font-weight:bold; font-style:times">Login</h3>
        <?php if ($error_message): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error_message) ?>
            </div>
        <?php endif; ?>
        <?php if ($success_message): ?>
            <div class="alert alert-success" role="alert">
                <?= htmlspecialchars($success_message) ?>
            </div>
        <?php endif; ?>
        <form action="auth.php" method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
/*$password = "Jasper"; 
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
echo $hashed_password;*/
?>