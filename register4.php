<?php
// register4.php
session_start();
$conn = new mysqli('localhost', 'root', '', 'stock_market');
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize input
    $username = $conn->real_escape_string(trim($_POST['username']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $first_name = $conn->real_escape_string(trim($_POST['first_name']));
    $last_name = $conn->real_escape_string(trim($_POST['last_name']));
    
    // Validation rules
    $errors = [];
    
    // Username validation (4-20 chars, alphanumeric + underscore)
    if (!preg_match('/^[a-zA-Z0-9_]{4,20}$/', $username)) {
        $errors[] = "Username must be 4-20 characters (letters, numbers, underscores only)";
    }
    
    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // First/Last name validation (letters, spaces, hyphens, apostrophes)
    if (!preg_match("/^[a-zA-Z-' ]{2,50}$/", $first_name)) {
        $errors[] = "First name must be 2-50 letters with optional hyphens or apostrophes";
    }
    
    if (!preg_match("/^[a-zA-Z-' ]{2,50}$/", $last_name)) {
        $errors[] = "Last name must be 2-50 letters with optional hyphens or apostrophes";
    }
    
    // Password validation (min 8 chars, at least 1 uppercase, 1 lowercase, 1 number)
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters";
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password needs at least 1 uppercase letter";
    } elseif (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Password needs at least 1 lowercase letter";
    } elseif (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password needs at least 1 number";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    // If no validation errors, proceed with registration
    if (empty($errors)) {
        // Check if username or email already exists
        $check_stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $errors[] = "Username or email already exists";
        } else {
            // Hash the password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user
            $insert_stmt = $conn->prepare("INSERT INTO users 
                (username, email, password_hash, first_name, last_name, balance, created_at, is_active) 
                VALUES (?, ?, ?, ?, ?, 10000.00, CURRENT_TIMESTAMP, TRUE)");
            $insert_stmt->bind_param("sssss", $username, $email, $password_hash, $first_name, $last_name);
            
            if ($insert_stmt->execute()) {
                $success = "Registration successful! You can now <a href='login5.php'>login</a>.";
            } else {
                $errors[] = "Registration failed: " . $conn->error;
            }
        }
    }
    
    // Combine all errors into one message
    if (!empty($errors)) {
        $error = implode("<br>", $errors);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #121826; /* dark navy blue */
            background-image: url('https://wallpapers.com/images/hd/trading-wallpaper-ynfqhj74ml8p96ca.jpg'); /* your trading background image file path */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: #d1d5db; /* light grey text */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        /* Add translucent black overlay over background image */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: rgba(18, 24, 38, 0.8);
            z-index: 0;
        }
        .register-box {
            position: relative;
            z-index: 1;
            background: #1e293b; /* dark blue-gray */
            padding: 30px 35px;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgb(17 24 39 / 0.7);
            width: 380px;
        }
        h2 {
            text-align: center;
            color: #60a5fa; /* light blue */
            margin-top: 0;
            margin-bottom: 25px;
            font-weight: 700;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            color: #93c5fd; /* lighter blue */
        }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #334155; /* dark slate gray */
            border-radius: 5px;
            background: #0f172a; /* near-black navy */
            color: #e0e7ff; /* lightest blue */
            font-size: 15px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #3b82f6; /* medium bright blue */
            background: #1e293b;
        }
        .requirements {
            font-size: 12px;
            color: #94a3b8; /* steel gray */
            margin-top: 4px;
            margin-left: 5px;
            font-style: italic;
        }
        button {
            width: 100%;
            padding: 14px;
            background: #ef4444; /* dark red */
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 7px;
            font-size: 17px;
            font-weight: 700;
            margin-top: 15px;
            box-shadow: 0 4px 12px rgb(239 68 68 / 0.6);
            transition: background-color 0.3s ease;
        }
        button:hover {
            background: #dc2626; /* brighter red */
        }
        .error {
            color: #f87171; /* light red */
            background: #581c1c; /* dark maroon */
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
        }
        .success {
            color: #4ade80; /* light green */
            background: #164e03; /* dark green */
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
        }
        .login-link {
            text-align: center;
            margin-top: 24px;
            color: #94a3b8;
        }
        .login-link a {
            color: #60a5fa;
            font-weight: 600;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>Create Account</h2>

        <?php if (!empty($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" id="registerForm">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="johndoe123" required>
                <div class="requirements">4-20 characters (letters, numbers, _ only)</div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="john@example.com" required>
            </div>

            <div class="form-group">
                <label for="first_name">First Name</label>
                <input type="text" id="first_name" name="first_name" placeholder="John" required>
                <div class="requirements">Letters, spaces, hyphens or apostrophes</div>
            </div>

            <div class="form-group">
                <label for="last_name">Last Name</label>
                <input type="text" id="last_name" name="last_name" placeholder="Doe" required>
                <div class="requirements">Letters, spaces, hyphens or apostrophes</div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
                <div class="requirements">Min 8 chars with 1 uppercase, 1 lowercase, 1 number</div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••" required>
            </div>

            <button type="submit">Register</button>
        </form>

        <div class="login-link">
            Already have an account? <a href="login5.php">Sign in</a>
        </div>
    </div>

    <script>
        // Client-side validation for better UX
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;

            if (password !== confirm) {
                alert("Passwords don't match!");
                e.preventDefault();
                return false;
            }
            return true;
        });
    </script>
</body>
</html>