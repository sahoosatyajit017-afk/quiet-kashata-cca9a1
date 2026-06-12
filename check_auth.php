<?php
session_start();

// 1. Grab the target destination and subject name from the URL query strings
$redirect_to = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
$subject = isset($_GET['subject']) ? $_GET['subject'] : 'Study Material';

// 2. Gatekeeper Logic: If user is securely logged in, pass them straight through!
if (isset($_SESSION['user_id'])) {
    header("Location: " . $redirect_to . "?subject=" . urlencode($subject));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentication Required - EduLib</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: #f8faff; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        
        /* Message Card Frame */
        .emergency-card { background: #ffffff; width: 100%; max-width: 500px; padding: 40px; border-radius: 24px; text-align: center; box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08); border: 1px solid #fee2e2; }
        
        /* Attention Locking Pulse Icon */
        .icon-pulse-box { width: 80px; height: 80px; background-color: #fef2f2; color: #ef4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 25px auto; position: relative; border: 2px solid #fee2e2; }
        .icon-pulse-box::after { content: ''; position: absolute; width: 100%; height: 100%; border-radius: 50%; border: 2px solid #ef4444; opacity: 0.4; animation: pulseRadar 2s infinite ease-out; }
        @keyframes pulseRadar { 0% { transform: scale(1); opacity: 0.4; } 100% { transform: scale(1.4); opacity: 0; } }
        
        h2 { font-size: 24px; color: #0f172a; font-weight: 800; margin-bottom: 12px; }
        .subject-badge { display: inline-block; padding: 4px 12px; background: #f1f5f9; color: #475569; border-radius: 6px; font-size: 13px; font-weight: 700; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 0.5px; }
        p { font-size: 14px; color: #64748b; line-height: 1.6; margin-bottom: 30px; }
        
        /* Action buttons alignment */
        .action-container { display: flex; flex-direction: column; gap: 12px; }
        .btn-action { width: 100%; padding: 14px; border-radius: 12px; font-weight: 700; font-size: 15px; text-decoration: none; text-align: center; transition: all 0.2s; }
        .btn-login { background-color: #ef4444; color: #ffffff; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15); }
        .btn-login:hover { background-color: #dc2626; }
        .btn-back { background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
        .btn-back:hover { background-color: #e2e8f0; }
    </style>
</head>
<body>

<div class="emergency-card">
    <div class="icon-pulse-box">
        <i class="fa-solid fa-lock"></i>
    </div>
    <h2>Access Restricted</h2>
    <span class="subject-badge">🎯 Locked: <?php echo htmlspecialchars($subject); ?> Section</span>
    <p>You must be securely authenticated into an official student account to download resources, browse specific categories, or inspect master files inside this sector.</p>
    
    <div class="action-container">
        <a href="login.php" class="btn-action btn-login"><i class="fa-solid fa-right-to-bracket"></i> Log In to Your Account</a>
        <a href="index.php" class="btn-action btn-back"><i class="fa-solid fa-arrow-left"></i> Return to Homepage</a>
    </div>
</div>

</body>
</html>