<?php
require_once 'includes/db.php';
$message = '';
$message_class = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    if (!empty($user) && !empty($email) && !empty($pass)) {
        try {
            $check = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $check->execute([$user, $email]);
            
            if ($check->rowCount() > 0) {
                $message = "Username or Email already registered!";
                $message_class = "error";
            } else {
                $hashed_password = password_hash($pass, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                if ($stmt->execute([$user, $email, $hashed_password])) {
                    $message = "Account created successfully! You can now log in.";
                    $message_class = "success";
                }
            }
        } catch (PDOException $e) {
            $message = "An error occurred: " . $e->getMessage();
            $message_class = "error";
        }
    } else {
        $message = "Please fill in all fields.";
        $message_class = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - EduLib</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
       * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: #f8faff; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        
        /* Flex direction is standard: Design-side automatically comes first on the left */
        .split-container { display: flex; background: #ffffff; width: 100%; max-width: 950px; min-height: 580px; border-radius: 24px; box-shadow: 0 15px 35px rgba(15, 23, 42, 0.06); overflow: hidden; }
        
        /* Left Side: Creative Graphic Vector Layout Panel */
        .design-side { flex: 1; background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%); color: white; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px; position: relative; }
        
        /* Geometric Core Floating Abstract Blob Shape styling */
        .graphic-art { width: 160px; height: 160px; background: rgba(255, 255, 255, 0.15); border: 4px dashed rgba(255, 255, 255, 0.5); border-radius: 63% 37% 41% 59% / 44% 56% 44% 56%; animation: floatBlob 6s ease-in-out infinite; display: flex; align-items: center; justify-content: center; font-size: 60px; color: white; margin-bottom: 30px; }
        @keyframes floatBlob { 0%, 100% { border-radius: 63% 37% 41% 59% / 44% 56% 44% 56%; transform: translateY(0px); } 50% { border-radius: 45% 55% 60% 40% / 50% 60% 40% 50%; transform: translateY(-10px); } }
        
        .design-side h2 { font-size: 26px; font-weight: 700; margin-bottom: 12px; text-align: center; }
        .design-side p { color: #fecaca; font-size: 14px; text-align: center; line-height: 1.6; max-width: 280px; }
        
        /* Right Side: Signup Inputs fields container block */
        .form-side { flex: 1; padding: 50px 60px; display: flex; flex-direction: column; justify-content: center; }
        
        /* Platform Branding headers attributes */
        .logo { font-size: 24px; font-weight: 800; color: #0f172a; margin-bottom: 5px; display: flex; align-items: center; gap: 8px; }
        .logo span { color: #ef4444; }
        .logo i { color: #ef4444; }
        .subtitle { font-size: 14px; color: #64748b; margin-bottom: 35px; font-weight: 500; }
        
        /* Dynamic form components blocks layout fields classes */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        .input-wrapper { position: relative; display: flex; align-items: center; }
        .input-wrapper i { position: absolute; left: 16px; color: #94a3b8; font-size: 16px; }
        .form-control { width: 100%; padding: 14px 14px 14px 48px; border: 2px solid #e2e8f0; border-radius: 12px; font-size: 14px; outline: none; background-color: #f8fafc; transition: all 0.2s; }
        .form-control:focus { border-color: #ef4444; background-color: #fff; box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.08); }
        
        /* Submit Buttons details specifications handles */
        .btn-auth { width: 100%; padding: 14px; background-color: #ef4444; color: white; border: none; border-radius: 12px; font-weight: 700; font-size: 15px; cursor: pointer; margin-top: 8px; transition: background 0.2s; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15); }
        .btn-auth:hover { background-color: #dc2626; }
        
        /* Alerts alerts feedback messages blocks elements panels */
        .alert { padding: 12px 15px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; text-align: center; font-weight: 600; }
        .alert.success { background-color: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        .alert.error { background-color: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        
        .switch-page { text-align: center; margin-top: 25px; font-size: 14px; color: #64748b; }
        .switch-page a { color: #ef4444; text-decoration: none; font-weight: 700; }
        .switch-page a:hover { text-decoration: underline; }

        @media (max-width: 768px) { .design-side { display: none; } .split-container { max-width: 460px; } .form-side { padding: 40px 30px; } }
    </style>
</head>
<body>

<div class="split-container">
    <div class="design-side">
        <div class="graphic-art">
            <i class="fa-solid fa-rocket"></i>
        </div>
        <h2>Join Register</h2>
        <p>Set up an account instantly to bookmark files and download revision guides.</p>
    </div>

    <div class="form-side">
        <div class="logo"><i class="fa-solid fa-book-open"></i>Edu<span>Lib</span></div>
        <div class="subtitle">Create your student account below.</div>

        <?php if(!empty($message)): ?>
            <div class="alert <?php echo $message_class; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST" autocomplete="off">
            <div class="form-group">
                <label>Username</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="username" class="form-control" placeholder="Choose a username" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Email Address</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" class="form-control" placeholder="name@example.com" autocomplete="off" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" class="form-control" placeholder="Create a password" autocomplete="new-password" required>
                </div>
            </div>
            
            <button type="submit" class="btn-auth">Register Account</button>
        </form>

        <div class="switch-page">
            Already have an account? <a href="login.php">Log In</a>
        </div>
    </div>
</div>

</body>
</html>