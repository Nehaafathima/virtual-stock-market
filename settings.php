<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'stock_market_game');
$message = '';
$user = ['username' => '', 'email' => '', 'theme' => 'light', 'notifications' => 0, 'risk_level' => 'medium'];

// Redirect if not logged in
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch current user data including preferences
$stmt = $conn->prepare("SELECT username, email, theme, notifications, risk_level FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Change Username
    if (isset($_POST['change_username'])) {
        $new_username = trim($_POST['new_username']);
        if (empty($new_username)) {
            $message = "Username cannot be empty.";
        } elseif ($new_username === $user['username']) {
            $message = "New username is the same as current username.";
        } else {
            $check_stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ? AND user_id != ?");
            $check_stmt->bind_param("si", $new_username, $user_id);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            if ($check_result->num_rows > 0) {
                $message = "Username already taken. Please choose another.";
            } else {
                $update_stmt = $conn->prepare("UPDATE users SET username = ? WHERE user_id = ?");
                $update_stmt->bind_param("si", $new_username, $user_id);
                if ($update_stmt->execute()) {
                    $message = "Username updated successfully!";
                    $user['username'] = $new_username;
                } else {
                    $message = "Error updating username.";
                }
                $update_stmt->close();
            }
            $check_stmt->close();
        }
    }

    // Change Password
    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        $check_stmt = $conn->prepare("SELECT password_hash FROM users WHERE user_id = ?");
        $check_stmt->bind_param("i", $user_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        $db_user = $check_result->fetch_assoc();
        $check_stmt->close();

        if (!password_verify($current_password, $db_user['password_hash'])) {
            $message = "Current password is incorrect.";
        } elseif ($new_password !== $confirm_password) {
            $message = "New passwords do not match.";
        } elseif (strlen($new_password) < 8) {
            $message = "Password must be at least 8 characters long.";
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE user_id = ?");
            $update_stmt->bind_param("si", $hashed_password, $user_id);
            if ($update_stmt->execute()) {
                $message = "Password updated successfully!";
            } else {
                $message = "Error updating password.";
            }
            $update_stmt->close();
        }
    }

    // Change Email
    if (isset($_POST['change_email'])) {
        $new_email = trim($_POST['new_email']);
        if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
            $message = "Invalid email format.";
        } elseif ($new_email === $user['email']) {
            $message = "New email is the same as current email.";
        } else {
            $check_stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
            $check_stmt->bind_param("si", $new_email, $user_id);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            if ($check_result->num_rows > 0) {
                $message = "Email already in use. Please choose another.";
            } else {
                $update_stmt = $conn->prepare("UPDATE users SET email = ? WHERE user_id = ?");
                $update_stmt->bind_param("si", $new_email, $user_id);
                if ($update_stmt->execute()) {
                    $message = "Email updated successfully!";
                    $user['email'] = $new_email;
                } else {
                    $message = "Error updating email.";
                }
                $update_stmt->close();
            }
            $check_stmt->close();
        }
    }
/*
    // Change Preferences
    if (isset($_POST['change_preferences'])) {
        $theme = $_POST['theme'] ?? 'light';
        $notifications = isset($_POST['notifications']) ? 1 : 0;
        $risk_level = $_POST['risk_level'] ?? 'medium';

        $update_stmt = $conn->prepare("UPDATE users SET theme = ?, notifications = ?, risk_level = ? WHERE user_id = ?");
        $update_stmt->bind_param("sisi", $theme, $notifications, $risk_level, $user_id);
        if ($update_stmt->execute()) {
            $message = "Preferences updated successfully!";
            $user['theme'] = $theme;
            $user['notifications'] = $notifications;
            $user['risk_level'] = $risk_level;
        } else {
            $message = "Error updating preferences.";
        }
        $update_stmt->close();
    }
    */
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Stock Market Game - Settings</title>
    <style>
body {
    font-family: 'Inter', sans-serif;
    line-height: 1.6;
    margin: 0;
    padding: 20px;
    background-color: #121826; /* dark navy */
    color: #cbd5e1; /* light grey */
}
.container {
    max-width: 800px;
    margin: 0 auto;
    background: #1e293b; /* dark blue-gray */
    padding: 30px 40px;
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.7);
}
h1 {
    font-size: 2.4rem;
    font-weight: 700;
    margin-bottom: 25px;
    color: #3b82f6; /* bright blue */
    border-bottom: 3px solid #2563eb;
    padding-bottom: 10px;
}
h2 {
    margin: 0;
    font-weight: 600;
    color: #60a5fa; /* lighter blue */
}
.settings-section {
    margin-bottom: 20px;
    border: 1px solid #334155;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
    background-color: #0f172a;
}
.toggle-header {
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 20px;
    background-color: #1e293b;
    color: #cbd5e1;
    user-select: none;
    transition: background-color 0.3s ease, color 0.3s ease;
}
.toggle-header:hover, .toggle-header.active {
    background-color: #3b82f6;
    color: white;
}
.toggle-header::after {
    content: "+";
    font-size: 24px;
    font-weight: 900;
    line-height: 1;
}
.toggle-header.active::after {
    content: "−";
}
.toggle-content {
    display: none;
    padding: 20px 25px;
    background-color: #121826;
    animation: fadeIn 0.3s ease forwards;
}
.toggle-content.show {
    display: block;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}
.form-group {
    margin-bottom: 18px;
}
label {
    display: block;
    margin-bottom: 7px;
    font-weight: 600;
    color: #94a3b8; /* softer grey */
}
input[type="text"],
input[type="password"],
input[type="email"],
select {
    width: 100%;
    padding: 11px 14px;
    border: 1px solid #334155;
    border-radius: 6px;
    box-sizing: border-box;
    font-size: 15px;
    font-weight: 400;
    color: #e0e7ff;
    background-color: #1e293b;
    transition: border-color 0.3s ease;
}
input[type="text"]:focus,
input[type="password"]:focus,
input[type="email"]:focus,
select:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 6px rgba(59,130,246,0.5);
    background-color: #121826;
}
button {
    background-color: #ef4444; /* dark red */
    color: white;
    padding: 14px 0;
    border: none;
    border-radius: 8px;
    font-size: 17px;
    font-weight: 600;
    cursor: pointer;
    width: 100%;
    transition: background-color 0.3s ease;
    margin-top: 10px;
}
button:hover {
    background-color: #b91c1c; /* darker red */
}
.message {
    padding: 14px 18px;
    border-radius: 7px;
    margin-bottom: 18px;
    font-weight: 600;
    font-size: 1rem;
}
.success {
    background-color: #164e03;
    color: #4ade80;
}
.error {
    background-color: #581c1c;
    color: #f87171;
}


    </style>
</head>
<body>
    <div class="container">
        <h1>Account Settings</h1>
        
        <?php if (!empty($message)): ?>
            <div class="message <?php echo (stripos($message, 'success') !== false) ? 'success' : 'error'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="settings-section">
            <div class="toggle-header" onclick="toggleSection('usernameSection', this)">
                <h2>Change Username</h2>
            </div>
            <div class="toggle-content" id="usernameSection">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="current_username">Current Username:</label>
                        <input type="text" id="current_username" value="<?php echo htmlspecialchars($user['username']); ?>" readonly />
                    </div>
                    <div class="form-group">
                        <label for="new_username">New Username:</label>
                        <input type="text" id="new_username" name="new_username" required />
                    </div>
                    <button type="submit" name="change_username">Update Username</button>
                </form>
            </div>
        </div>
        
        <div class="settings-section">
            <div class="toggle-header" onclick="toggleSection('passwordSection', this)">
                <h2>Change Password</h2>
            </div>
            <div class="toggle-content" id="passwordSection">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="current_password">Current Password:</label>
                        <input type="password" id="current_password" name="current_password" required />
                    </div>
                    <div class="form-group">
                        <label for="new_password">New Password:</label>
                        <input type="password" id="new_password" name="new_password" required />
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm New Password:</label>
                        <input type="password" id="confirm_password" name="confirm_password" required />
                    </div>
                    <button type="submit" name="change_password">Update Password</button>
                </form>
            </div>
        </div>
        
        <div class="settings-section">
            <div class="toggle-header" onclick="toggleSection('emailSection', this)">
                <h2>Change Email</h2>
            </div>
            <div class="toggle-content" id="emailSection">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="current_email">Current Email:</label>
                        <input type="email" id="current_email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly />
                    </div>
                    <div class="form-group">
                        <label for="new_email">New Email:</label>
                        <input type="email" id="new_email" name="new_email" required />
                    </div>
                    <button type="submit" name="change_email">Update Email</button>
                </form>
            </div>
        </div>
        
        
    </div>

    <script>
        function toggleSection(sectionId, header) {
            const section = document.getElementById(sectionId);
            section.classList.toggle('show');
            header.classList.toggle('active');
        }

        // Automatically expand section if there's an error related to that section
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (isset($_POST['change_username']) && !empty($message)): ?>
                toggleSection('usernameSection', document.querySelector('#usernameSection').previousElementSibling);
            <?php elseif (isset($_POST['change_password']) && !empty($message)): ?>
                toggleSection('passwordSection', document.querySelector('#passwordSection').previousElementSibling);
            <?php elseif (isset($_POST['change_email']) && !empty($message)): ?>
                toggleSection('emailSection', document.querySelector('#emailSection').previousElementSibling);
            <?php elseif (isset($_POST['change_preferences']) && !empty($message)): ?>
                toggleSection('preferencesSection', document.querySelector('#preferencesSection').previousElementSibling);
            <?php endif; ?>
        });
    </script>
</body>
</html>