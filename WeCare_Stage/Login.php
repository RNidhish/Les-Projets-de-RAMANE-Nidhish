<?php
session_start();
include('Db_connection.php');

// Database functions
function getmail($email) {
    global $dbh;
    $stmt = $dbh->prepare("SELECT * FROM wecare.users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function registerUser($name, $email, $password) {
    global $dbh;
    // Check if email already exists
    $existingUser = getmail($email);
    if ($existingUser) {
        return "Email already registered";
    }
    
    try {
        $stmt = $dbh->prepare("INSERT INTO wecare.users (name, email, password, role) VALUES (?, ?, ?, 'patient')");
        $stmt->execute([$name, $email, $password]);
        return true;
    } catch (PDOException $e) {
        return "Registration failed: " . $e->getMessage();
    }
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['login'])) {
        // Login logic
        $email = $_POST['email'];
        $password = $_POST['password'];
        
        // Check if email is already blocked (ends with _)
      if (str_ends_with($email, '_')) {
        $error = "This account is currently logged in elsewhere";

        } else {
            $user = getmail($email);
            
            if ($user && $password == $user['password']) {
                // Block the email by updating it with _ prefix
                $blocked_email = '_' . $email;
                $stmt = $dbh->prepare("UPDATE wecare.users SET email = ? WHERE user_id = ?");
                $stmt->execute([$blocked_email, $user['user_id']]);
                
                // Set session variables
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['email'] = $email; // Store original email
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                
                // Redirect based on role
                switch ($user['role']) {
                    case 'patient':
                        header("Location: Homepage.php");
                        exit;
                    case 'doctor':
                        header("Location: DoctorDashboard.php");
                        exit;
                    case 'admin':
                        header("Location: AdminDashboard.php");
                        exit;
                }
            } else {
                $login_error = "Invalid email or password";
            }
        }
    } elseif (isset($_POST['register'])) {
        // Registration logic
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        
        $result = registerUser($name, $email, $password);
        if ($result === true) {
            $register_success = "Registration successful! Please login.";
            
        } else {
            $register_error = $result;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WeCare</title>
  <link rel="icon" href="images/logo_site.png">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="loginpage">
    <div class="main-wrapper">
      <div class="image-section">
        <img class="login_img" src="images/o-DOCTOR-facebook 1.png" alt="Doctor Image">
      </div>
      <div class="form-section">
        <div class="toggle-buttons">
          <button id="show-register">REGISTER</button>
          <button id="show-login" class="active">LOGIN</button>
        </div>

        <!-- Login Form -->
        <form id="login-form" class="form" method="POST">
          <input type="hidden" name="login" value="1">
          <h2>Login</h2>
          <?php if (isset($login_error)): ?>
              <div class="error-message"><?php echo htmlspecialchars($login_error); ?></div>
          <?php endif; ?>
          <?php if (isset($register_success)): ?>
              <div class="success-message"><?php echo htmlspecialchars($register_success); ?></div>
          <?php endif; ?>
          <input type="email" name="email" placeholder="Enter your email" required>
          <input type="password" name="password" placeholder="Enter your password" required>
          <button type="submit">LOGIN</button>
          <p>Not a user? <span id="switch-to-register">Register now</span></p>
        </form>

        <!-- Registration Form -->
        <form id="register-form" class="form hidden" method="POST">
          <input type="hidden" name="register" value="1">
          <h2>Register</h2>
          <?php if (isset($register_error)): ?>
              <div class="error-message"><?php echo htmlspecialchars($register_error); ?></div>
          <?php endif; ?>
          <input type="text" name="name" placeholder="Enter your name" required>
          <input type="email" name="email" placeholder="Enter your email" required>
          <input type="password" name="password" placeholder="Enter your password" required>
          <button type="submit">REGISTER</button>
          <p>Already have an account? <span id="switch-to-login">Login now</span></p>
        </form>
      </div>
    </div>
  </main>

  <script src="script.js"></script>
</body>
</html>