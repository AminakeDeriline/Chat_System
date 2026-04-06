

<?php
include 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (empty($username) || empty($email) || empty($pass)) {
        $error = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } elseif (strlen($pass) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'Username or email already exists';
        } else {
            $hashed = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed);
            
            if ($stmt->execute()) {
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['username'] = $username;
                header("Location: chat.php");
                exit;
            } else {
                $error = 'Registration failed. Try again.';
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EchoChat • Register</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Space+Grotesk:wght@500&display=swap');
        :root { --primary: #00a884; --text: #e9edef; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a0f1c, #111b21);
            color: var(--text);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            background: rgba(32,44,51,0.95);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.4);
            width: 100%; max-width: 420px;
            padding: 40px 36px;
            border: 1px solid rgba(0,168,132,0.2);
        }
        .logo { 
            font-family: 'Space Grotesk', sans-serif; 
            font-size: 32px; 
            text-align: center; 
            color: var(--primary);
            margin-bottom: 8px;
        }
        h1 { text-align:center; font-size:28px; margin-bottom:8px; }
        p { color:#8696a0; text-align:center; margin-bottom:32px; }
        .form-group { margin-bottom:20px; }
        .form-group label { display:block; margin-bottom:6px; color:#8696a0; font-size:14px; }
        .form-input {
            width:100%; padding:14px 18px; background:#2a3942; border:2px solid transparent;
            border-radius:12px; color:var(--text); font-size:16px;
        }
        .form-input:focus {
            outline:none; border-color:var(--primary); box-shadow:0 0 0 4px rgba(0,168,132,0.2);
        }
        .btn {
            width:100%; padding:14px; background:var(--primary); color:#fff;
            border:none; border-radius:12px; font-size:16px; font-weight:600; cursor:pointer;
        }
        .error { background:#ff3b30; color:#fff; padding:12px; border-radius:12px; text-align:center; margin-bottom:20px; }
        .toggle-link { text-align:center; margin-top:24px; color:#8696a0; }
        .toggle-link a { color:var(--primary); text-decoration:none; }
    </style>
</head>
<body >
    <div class="auth-card">
        <div class="logo">EchoChat</div>
        <h1>Create Account</h1>
        <p>Join secure messaging</p>
        
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-input" required placeholder="johndoe">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-input" required placeholder="you@example.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-input" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn">Register</button>
        </form>
        
        <div class="toggle-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</body>
</html>