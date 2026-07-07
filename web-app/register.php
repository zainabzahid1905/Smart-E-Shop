<?php
session_start();
require 'config/db.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm']);

    if ($password !== $confirm) {
        $error = "Passwords do not match!";
    } else {
        $check = pg_query($conn, "SELECT * FROM \"UserTbl\" WHERE \"Uemail\"='$email'");
        if (pg_num_rows($check) > 0) {
            $error = "Email already registered!";
        } else {
            $insert = pg_query($conn, "INSERT INTO \"UserTbl\" (\"Uname\", \"Uemail\", \"Upassword\", \"Role\") 
                                       VALUES ('$name', '$email', '$password', 'User')");
            if ($insert) {
                $success = "Account created! You can login now.";
            } else {
                $error = "Something went wrong. Try again!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Smart E-Shop</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
    font-family: 'Poppins', sans-serif;
    background: 
        linear-gradient(rgba(26,26,46,0.85), rgba(28,87,137,0.85)),
        url('https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1600') center/cover no-repeat fixed;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

        .wrapper {
            display: flex;
            width: 900px;
            min-height: 600px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4);
        }

        /* LEFT SIDE */
        .left-panel {
            flex: 1;
            background: url('https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800') center/cover no-repeat;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 40px;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(28,87,137,0.3), rgba(52,21,20,0.85));
        }

        .left-panel .brand {
            position: relative;
            z-index: 1;
            margin-bottom: auto;
            padding-top: 10px;
        }

        .left-panel .brand h1 {
            font-size: 26px;
            font-weight: 700;
            color: white;
        }

        .left-panel .brand span { color: #E17888; }

        .left-panel .tagline {
            position: relative;
            z-index: 1;
        }

        .left-panel .tagline h2 {
            font-size: 28px;
            font-weight: 700;
            color: white;
            line-height: 1.3;
            margin-bottom: 10px;
        }

        .left-panel .tagline p {
            font-size: 14px;
            color: rgba(255,255,255,0.75);
        }

        .dots {
            display: flex;
            gap: 8px;
            margin-top: 16px;
            position: relative;
            z-index: 1;
        }

        .dot { width: 28px; height: 4px; border-radius: 2px; background: rgba(255,255,255,0.3); }
        .dot.active { background: #AE3B8B; }

        /* RIGHT SIDE */
        .right-panel {
            flex: 1;
            background: #16213e;
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right-panel h2 {
            font-size: 26px;
            font-weight: 700;
            color: white;
            margin-bottom: 6px;
        }

        .right-panel .subtitle {
            font-size: 13px;
            color: #888;
            margin-bottom: 28px;
        }

        .right-panel .subtitle a {
            color: #AE3B8B;
            text-decoration: none;
            font-weight: 500;
        }

        .form-group { margin-bottom: 16px; }

        .form-group label {
            display: block;
            font-size: 12px;
            color: #aaa;
            margin-bottom: 8px;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            background: #0f3460;
            border: 1.5px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            font-size: 14px;
            color: white;
            outline: none;
            font-family: 'Poppins', sans-serif;
            transition: border 0.2s;
        }

        .form-group input::placeholder { color: #555; }
        .form-group input:focus { border-color: #AE3B8B; }

        .error-msg {
            background: rgba(174,59,139,0.15);
            border: 1px solid #AE3B8B;
            color: #E17888;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }

        .success-msg {
            background: rgba(28,87,137,0.2);
            border: 1px solid #1C5789;
            color: #64b5f6;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }

        .success-msg a { color: #AE3B8B; font-weight: 600; text-decoration: none; }

        .register-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #AE3B8B, #1C5789);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            transition: opacity 0.2s;
            margin-top: 6px;
        }

        .register-btn:hover { opacity: 0.9; }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }

        .login-link a {
            color: #AE3B8B;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="wrapper">

    <!-- LEFT PANEL -->
    <div class="left-panel">
        <div class="brand">
            <h1>🛍️ Smart <span>E-Shop</span></h1>
        </div>
        <div class="tagline">
            <h2>Join Us Today<br>& Shop Away!</h2>
            <p>Create your account and start<br>exploring amazing deals.</p>
            <div class="dots">
                <div class="dot"></div>
                <div class="dot active"></div>
                <div class="dot"></div>
            </div>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
        <h2>Create Account ✨</h2>
        <p class="subtitle">Already have an account? <a href="index.php">Login here</a></p>

        <?php if ($error): ?>
            <div class="error-msg">⚠️ <?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-msg">✅ <?= $success ?> <a href="index.php">Login</a></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Create a password" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm" placeholder="Confirm your password" required>
            </div>
            <button type="submit" class="register-btn">Create Account →</button>
        </form>

        <div class="login-link">
            Already registered? <a href="index.php">Login here</a>
        </div>
    </div>

</div>

</body>
</html>