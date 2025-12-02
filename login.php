<?php
// -------------------------
// DATABASE CONNECTION
// -------------------------
$pdo = new PDO("mysql:host=localhost;dbname=User_Manager;charset=utf8","root","");

// -------------------------
// SESSION START
// -------------------------
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// -------------------------
// LOGIN LOGIC
// -------------------------
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT id, password, status FROM user_account WHERE email=?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if ($user['password'] === $password) {
                if ($user['status'] === 'Blocked') {
                    $error = "Your account is blocked.";
                } else {
                    $_SESSION['user_id'] = $user['id'];
                    header("Location: index.php");
                    exit();
                }
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Please enter email and password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - The App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Full height for login page */
        body, html {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* Flex container for login page */
        .login-container {
            display: flex;
            flex-direction: row;
            height: 100vh;
        }

        /* Left side (form) */
        .login-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 50px;
            background-color: #fff;
        }

        /* Form styling */
        .login-left form {
            width: 100%;
            max-width: 400px;
        }

        /* Logo styling */
        .logo {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 30px;
            color: #1d4ed8; /* blue color */
        }

        /* Right side (image) */
        .login-right {
            flex: 1;
            background-image: url('right image.png'); /* relative path */
            background-size: cover;
            background-position: center;
        }

        /* Responsive for mobile */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }
            .login-right {
                height: 200px;
                flex: none;
            }
        }
    </style>
</head>
<body>
<div class="login-container">
    <!-- LEFT SIDE FORM -->
    <div class="login-left">
        <div class="logo">THE APP</div>

        <form method="POST">
            <h5 class="mb-3">Sign in to The App</h5>

            <?php if($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="E-mail" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" name="remember" class="form-check-input" id="rememberCheck">
                <label class="form-check-label" for="rememberCheck">Remember me</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Sign In</button>

            <div class="d-flex justify-content-between mt-3">
                <a href="register.php">Sign up</a>
                <a href="forgot_password.php">Forgot password?</a>
            </div>
        </form>
    </div>

    <!-- RIGHT SIDE IMAGE -->
    <div class="login-right"></div>
</div>
</body>
</html>
