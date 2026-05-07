<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'stock_market');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Special case for admin login
    if ($email === 'admin@admin.com' && $password === 'admin123') {
        $_SESSION['user'] = [
            'user_id' => 0,
            'username' => 'admin',
            'email' => 'admin@admin.com',
            'first_name' => 'Admin',
            'last_name' => 'User',
            'balance' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'last_login' => date('Y-m-d H:i:s'),
            'is_active' => true,
            'is_admin' => true
        ];
        $_SESSION['user_id'] = 0;
        $_SESSION['username'] = 'admin';
        header("Location: admin.php");
        exit();
    }

    // Prepare statement to get all user fields
    $stmt = $conn->prepare("SELECT user_id, username, email, password_hash, first_name, last_name, balance, created_at, last_login, is_active FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password_hash'])) {
            if (!$user['is_active']) {
                $error = "Your account is inactive. Please contact support.";
            } else {
                // Update last login time
                $update_stmt = $conn->prepare("UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE user_id = ?");
                $update_stmt->bind_param("i", $user['user_id']);
                $update_stmt->execute();

                // Store user data in session
                $_SESSION['user'] = [
                    'user_id' => $user['user_id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'first_name' => $user['first_name'],
                    'last_name' => $user['last_name'],
                    'balance' => $user['balance'],
                    'created_at' => $user['created_at'],
                    'last_login' => $user['last_login'],
                    'is_active' => $user['is_active']
                ];
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                header("Location: ds4.php");
                exit();
            }
        } else {
            $error = "Login failed! Invalid email or password.";
        }
    } else {
        $error = "Login failed! Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - StockView</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #121826; /* dark navy */
            background-image: url('https://wallpapers.com/images/hd/trading-wallpaper-ynfqhj74ml8p96ca.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: #d1d5db; /* light gray */
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(18, 24, 38, 0.8);
            z-index: 0;
        }
        .login-box {
            position: relative;
            z-index: 1;
            width: 360px;
            background: #1e293b; /* dark blue-gray */
            padding: 28px 32px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgb(17 24 39 / 0.7);
        }
        h2 {
            color: #60a5fa;
            text-align: center;
            margin-top: 0;
            margin-bottom: 24px;
            font-weight: 700;
        }
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #334155;
            border-radius: 6px;
            background: #0f172a;
            color: #e0e7ff;
            font-size: 15px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        input[type="email"]:focus, input[type="password"]:focus {
            outline: none;
            border-color: #3b82f6;
            background: #1e293b;
        }
        button {
            width: 100%;
            padding: 14px;
            background: #ef4444; /* dark red */
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgb(239 68 68 / 0.6);
            transition: background-color 0.3s ease;
        }
        button:hover {
            background: #dc2626;
        }
        .error {
            background: #581c1c;
            color: #f87171;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
            text-align: center;
            font-weight: 600;
        }
        .register-link {
            margin-top: 20px;
            text-align: center;
            color: #94a3b8;
        }
        .register-link a {
            color: #60a5fa;
            font-weight: 600;
            text-decoration: none;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login</h2>
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required autofocus>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
            <div class="register-link">
                New user? <a href="register4.php">Create an account</a>
            </div>
        </form>
    </div>
</body>
</html>