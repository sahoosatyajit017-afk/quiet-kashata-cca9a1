<?php
session_start();
require_once 'includes/db.php';

// Only read $_POST data IF the user actually clicked "Sign In"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // These match the HTML input name elements perfectly now
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];

            if ($_SESSION['user_role'] === 'admin') {
                header("Location: admin/dashboard.php");
                exit;
            } else {
                header("Location: user/dashboard.php");
                exit;
            }
        } else {
            $error_message = "Invalid credentials.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EduLib</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: #f8faff; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        
        /* Two-column splits wrapper card */
        .split-container { display: flex; background: #ffffff; width: 100%; max-width: 950px; min-height: 580px; border-radius: 24px; box-shadow: 0 15px 35px rgba(15, 23, 42, 0.06); overflow: hidden; }
        
        /* Left Side: Form Block */
        .form-side { flex: 1; padding: 50px 60px; display: flex; flex-direction: column; justify-content: center; }
        
        /* Right Side: Vector Creative Design Panel */
        .design-side { flex: 1; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px; position: relative; }
        
        /* Geometric Vector Illustration Content */
        .graphic-art { width: 160px; height: 160px; background: rgba(239, 68, 68, 0.1); border: 4px dashed rgba(239, 68, 68, 0.4); border-radius: 38% 62% 63% 37% / 41% 44% 56% 59%; animation: floatBlob 6s ease-in-out infinite; display: flex; align-items: center; justify-content: center; font-size: 60px; color: #ef4444; margin-bottom: 30px; }
        @keyframes floatBlob { 0%, 100% { border-radius: 38% 62% 63% 37% / 41% 44% 56% 59%; transform: translateY(0px); } 50% { border-radius: 50% 50% 40% 60% / 60% 30% 70% 40%; transform: translateY(-10px); } }
        
        .design-side h2 { font-size: 26px; font-weight: 700; margin-bottom: 12px; text-align: center; }
        .design-side p { color: #94a3b8; font-size: 14px; text-align: center; line-height: 1.6; max-width: 280px; }
        
        /* Branding Elements */
        .logo { font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 5px; display: flex; align-items: center; gap: 8px; }
        .logo span { color: #ef4444; }
        .logo i { color: #ef4444; }
        .subtitle { font-size: 14px; color: #64748b; margin-bottom: 35px; font-weight: 500; }
        
        /* Custom UI Inputs fields styles */
        .form-group { margin-bottom: 22px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        .input-wrapper { position: relative; display: flex; align-items: center; }
        .input-wrapper i { position: absolute; left: 16px; color: #94a3b8; font-size: 16px; }
        .form-control { width: 100%; padding: 14px 14px 14px 48px; border: 2px solid #e2e8f0; border-radius: 12px; font-size: 14px; outline: none; background-color: #f8fafc; transition: all 0.2s; }
        .form-control:focus { border-color: #ef4444; background-color: #fff; box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.08); }
        
        /* Buttons design specifications */
        .btn-auth { width: 100%; padding: 14px; background-color: #ef4444; color: white; border: none; border-radius: 12px; font-weight: 700; font-size: 15px; cursor: pointer; margin-top: 8px; transition: background 0.2s; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15); }
        .btn-auth:hover { background-color: #dc2626; }
        
        /* Alerts validation tags */
        .alert { padding: 12px 15px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; text-align: center; font-weight: 600; }
        .alert.error { background-color: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        
        .switch-page { text-align: center; margin-top: 25px; font-size: 14px; color: #64748b; }
        .switch-page a { color: #ef4444; text-decoration: none; font-weight: 700; }
        .switch-page a:hover { text-decoration: underline; }

        /* Small screen adjustments wrapper bounds */
        @media (max-width: 768px) { .design-side { display: none; } .split-container { max-width: 460px; } .form-side { padding: 40px 30px; } }
    </style>
</head>
<body>

<div class="split-container">
    <div class="form-side">
        <div class="logo"><i class="fa-solid fa-book-open"></i>Edu<span>Lib</span></div>
        <div class="subtitle">Welcome back! Please enter your details.</div>

        <?php if(!empty($error_message)): ?>
            <div class="alert error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST" autocomplete="off">
            <div class="form-group">
                <label>Email Address</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" class="form-control" placeholder="Enter your registered email" autocomplete="off" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" autocomplete="new-password" required>
                </div>
            </div>

            <button type="submit" class="btn-auth">Sign In</button>
        </form> <div class="switch-page">
            Don't have an account? <a href="register.php">Create account</a>
        </div>
    </div>

    <div class="design-side">
        <div class="graphic-art">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <h2>Learn Smarter.</h2>
        <p>Unlock structured digital course modules, review handouts, and reference items seamlessly.</p>
    </div>
</div>

</body>
</html>