<?php
session_start();
require_once 'config.php';
require_once 'EventManager.php';

$error_message = '';
$success_message = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $database = new Database();
    $db = $database->getConnection();
    $userManager = new UserManager($db);
    
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (!empty($username) && !empty($password)) {
        $user = $userManager->authenticate($username, $password);
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['name'] = $user['name'];
            
            header('Location: index.php');
            exit();
        } else {
            $error_message = 'Invalid username or password!';
        }
    } else {
        $error_message = 'Please fill in all fields!';
    }
}

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $database = new Database();
    $db = $database->getConnection();
    $userManager = new UserManager($db);
    
    $data = [
        'username' => trim($_POST['reg_username']),
        'email' => trim($_POST['reg_email']),
        'password' => $_POST['reg_password'],
        'name' => trim($_POST['reg_name'])
    ];
    
    if (!empty($data['username']) && !empty($data['email']) && !empty($data['password']) && !empty($data['name'])) {
        if ($userManager->register($data)) {
            $success_message = 'Registration successful! You can now login.';
        } else {
            $error_message = 'Registration failed. Username or email may already exist.';
        }
    } else {
        $error_message = 'Please fill in all fields!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management Portal - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">



</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1><i class="fas fa-calendar-alt"></i> Event Portal</h1>
            <p>Login to manage events</p>
        </div>

        <!-- Alerts -->
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab active" onclick="showTab('login')">Login</button>
            <button class="tab" onclick="showTab('register')">Register</button>
        </div>

        <!-- Login Form -->
        <div id="login" class="form-content active">
            <form method="POST">
                <div class="form-group">
                    <label for="username">Username or Email</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" name="login" class="btn">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>

            <div class="sample-accounts">
                <h4>Sample Accounts:</h4>
                <p>Username: <code>admin</code> | Password: <code>admin123</code></p>
                <p>Username: <code>john_doe</code> | Password: <code>password123</code></p>
            </div>
        </div>

        <!-- Registration Form -->
        <div id="register" class="form-content">
            <form method="POST">
                <div class="form-group">
                    <label for="reg_name">Full Name</label>
                    <input type="text" id="reg_name" name="reg_name" required>
                </div>

                <div class="form-group">
                    <label for="reg_username">Username</label>
                    <input type="text" id="reg_username" name="reg_username" required>
                </div>
                
                <div class="form-group">
                    <label for="reg_email">Email</label>
                    <input type="email" id="reg_email" name="reg_email" required>
                </div>
                
                <div class="form-group">
                    <label for="reg_password">Password</label>
                    <input type="password" id="reg_password" name="reg_password" required>
                </div>
                
                <button type="submit" name="register" class="btn">
                    <i class="fas fa-user-plus"></i> Register
                </button>
            </form>
        </div>

        <div class="back-link">
            <a href="index.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>