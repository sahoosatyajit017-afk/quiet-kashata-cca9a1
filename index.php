<?php
session_start();
// Check if the user id session is set
$isLoggedIn = isset($_SESSION['user_id']) ? 'true' : 'false';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduLib - Learn Anytime, Anywhere</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- RESET & BASIC STYLES --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: #f8faff;
            color: #1e293b;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* --- NAVBAR UPGRADE --- */
        header {
            background-color: #ffffff;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.02);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid #f1f5f9;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
        }

        .logo span {
            color: #ef4444;
        }

        .logo i {
            color: #ef4444;
            font-size: 26px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 8px;
            font-weight: 600;
            color: #475569;
        }

        .nav-links li a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .nav-links li a:hover, .nav-links li.active a {
            color: #ef4444;
            background-color: #fef2f2;
        }

        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-login {
            padding: 11px 24px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            background: #ffffff;
            color: #334155;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-login:hover {
            border-color: #cbd5e1;
            background-color: #f8fafc;
            color: #0f172a;
        }

        .btn-register {
            padding: 12px 24px;
            background-color: #ef4444;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.2);
            transition: all 0.2s;
        }

        .btn-register:hover {
            background-color: #dc2626;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.25);
        }

        /* --- HERO SECTION --- */
        .hero {
            background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%);
            padding: 90px 0;
            position: relative;
            overflow: hidden;
        }

        .hero-grid {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
        }

        .hero-content {
            flex: 1;
            max-width: 560px;
        }

        .hero-content h1 {
            font-size: 52px;
            font-weight: 800;
            line-height: 1.15;
            color: #0f172a;
            margin-bottom: 22px;
            letter-spacing: -1px;
        }

        .hero-content h1 span {
            color: #ef4444;
        }

        .hero-content p {
            font-size: 16px;
            color: #475569;
            line-height: 1.65;
            margin-bottom: 35px;
        }

        .hero-buttons {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .btn-hero-explore {
            background-color: #ef4444;
            color: white;
            padding: 16px 32px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.25);
            transition: all 0.2s;
            cursor: pointer;
            border: none;
        }

        .btn-hero-explore:hover {
            background-color: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(239, 68, 68, 0.3);
        }

        .btn-hero-join {
            background-color: #ffffff;
            color: #1e293b;
            padding: 16px 32px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: 2px solid #e2e8f0;
            transition: all 0.2s;
        }

        .btn-hero-join:hover {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
            transform: translateY(-2px);
        }

        .hero-image-container {
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .hero-placeholder-art {
            width: 100%;
            max-width: 460px;
            height: auto;
            filter: drop-shadow(0 20px 40px rgba(15, 23, 42, 0.08));
        }

        /* --- CATEGORIES SECTION --- */
        .categories-section {
            padding: 90px 0;
            text-align: center;
        }

        .section-title {
            font-size: 34px;
            font-weight: 800;
            margin-bottom: 45px;
            color: #0f172a;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background-color: #ef4444;
            border-radius: 4px;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 70px;
        }

        .category-card {
            background-color: white;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 35px 25px;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.06);
            border-color: #cbd5e1;
        }

        .icon-wrapper {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 22px;
        }

        .cat-science .icon-wrapper { background-color: #eff6ff; color: #2563eb; }
        .cat-prog .icon-wrapper { background-color: #f0fdf4; color: #16a34a; }
        .cat-math .icon-wrapper { background-color: #fffbeb; color: #d97706; }
        .cat-history .icon-wrapper { background-color: #faf5ff; color: #7c3aed; }

        .category-card h3 {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #0f172a;
        }

        .category-card p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 25px;
            height: 42px;
        }

        .btn-explore {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            color: white;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            border: none;
            transition: opacity 0.2s;
        }
        .btn-explore:hover { opacity: 0.9; }

        .cat-science .btn-explore { background-color: #2563eb; }
        .cat-prog .btn-explore { background-color: #16a34a; }
        .cat-math .btn-explore { background-color: #d97706; }
        .cat-history .btn-explore { background-color: #7c3aed; }

        /* --- FEATURES BAR --- */
        .features-bar {
            background-color: #f1f5f9;
            border-radius: 24px;
            padding: 35px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            text-align: left;
        }

        .feature-item { display: flex; align-items: center; gap: 15px; }
        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .feat-org i { color: #ef4444; }
        .feat-dl i { color: #2563eb; }
        .feat-acc i { color: #16a34a; }
        .feat-qual i { color: #7c3aed; }

        .feature-text h4 { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 3px; }
        .feature-text p { font-size: 13px; color: #64748b; }

        /* --- FOOTER --- */
        footer {
            background-color: #0f172a;
            color: #94a3b8;
            padding: 50px 0;
            margin-top: 60px;
        }

        .footer-content { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; }
        .footer-logo { display: flex; align-items: center; gap: 10px; font-size: 22px; font-weight: 800; color: white; }
        .footer-logo i { color: #ef4444; }
        .social-links { display: flex; gap: 12px; }
        .social-icon {
            width: 40px;
            height: 40px;
            background-color: #1e293b;
            color: #cbd5e1;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .social-icon:hover { background-color: #ef4444; color: white; transform: translateY(-2px); }

        /* --- BEAUTIFUL INTERACTIVE MODAL INTERFACE --- */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(5px);
            display: none; 
            justify-content: center;
            align-items: center;
            z-index: 9999;
            padding: 20px;
        }

        .modal-card {
            background: #ffffff;
            width: 100%;
            max-width: 400px;
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            position: relative;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: modalSlideUp 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes modalSlideUp {
            from { transform: translateY(15px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-close-btn {
            position: absolute;
            top: 18px;
            right: 22px;
            background: none;
            border: none;
            font-size: 24px;
            color: #94a3b8;
            cursor: pointer;
            transition: color 0.2s;
        }
        .modal-close-btn:hover { color: #ef4444; }

        .modal-icon {
            width: 68px;
            height: 68px;
            background-color: #fef2f2;
            color: #ef4444;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 24px auto;
        }

        .modal-card h3 {
            font-size: 22px;
            color: #0f172a;
            margin-bottom: 12px;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .modal-card p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .modal-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .modal-btn {
            width: 100%;
            padding: 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            text-align: center;
            transition: all 0.2s;
        }

        .btn-signin-modal { background-color: #ef4444; color: white; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15); }
        .btn-signin-modal:hover { background-color: #dc2626; }
        .btn-signup-modal { background-color: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; }
        .btn-signup-modal:hover { background-color: #e2e8f0; }

        @media (max-width: 768px) {
            .hero-grid { flex-direction: column-reverse; text-align: center; }
            .hero-content { margin: 0 auto; }
            .hero-buttons { justify-content: center; }
            .nav-links, .nav-buttons { display: none; }
        }
    </style>
</head>
<body>

    <?php
    $categories = [
        [
            "class" => "cat-science",
            "icon" => "fa-flask",
            "title" => "Science",
            "desc" => "Physics, Chemistry and Biology Notes"
        ],
        [
            "class" => "cat-prog",
            "icon" => "fa-code",
            "title" => "Programming",
            "desc" => "Python, C, Java and Web Development"
        ],
        [
            "class" => "cat-math",
            "icon" => "fa-square-root-variable",
            "title" => "Mathematics",
            "desc" => "Algebra, Geometry and Calculus Notes"
        ],
        [
            "class" => "cat-history",
            "icon" => "fa-landmark",
            "title" => "History",
            "desc" => "World History and Civics Notes"
        ]
    ];
    ?>

    <header>
        <div class="container navbar">
            <a href="#" class="logo">
                <i class="fa-solid fa-book-open"></i> Edu<span>Lib</span>
            </a>
            <ul class="nav-links">
                <li class="active"><a href="#"><i class="fa-solid fa-house"></i> Home</a></li>
                <li><a href="about_contact.php#about"><i class="fa-solid fa-circle-info"></i> About Us</a></li>
                <li><a href="about_contact.php#contact"><i class="fa-solid fa-envelope"></i> Contact</a></li>
            </ul>
            <div class="nav-buttons">
                <a href="login.php" class="btn-login"><i class="fa-solid fa-user"></i> Login</a>
                <a href="register.php" class="btn-register"><i class="fa-solid fa-user-plus"></i> Register</a>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-content">
                <h1>Learn Smarter,<br><span>Not Harder.</span></h1>
                <p>EduLib is your one-stop platform to access high-quality study notes from different subjects and streams. Learn, grow and achieve your goals.</p>
                <div class="hero-buttons">
                    <button class="btn-hero-explore" onclick="checkAccess(event)"><i class="fa-solid fa-book-open"></i> Explore Notes</button>
                    <a href="register.php" class="btn-hero-join"><i class="fa-solid fa-user-plus"></i> Join Now</a>
                </div>
            </div>
            <div class="hero-image-container">
                <img src="https://illustrations.popsy.co/amber/studying.svg" alt="Studying Art" class="hero-placeholder-art">
            </div>
        </div>
    </section>

    <main class="container categories-section">
        <h2 class="section-title">Explore Categories</h2>
        
        <div class="category-grid">
            <?php foreach($categories as $cat): ?>
                <div class="category-card <?php echo $cat['class']; ?>">
                    <div class="icon-wrapper">
                        <i class="fa-solid <?php echo $cat['icon']; ?>"></i>
                    </div>
                    <h3><?php echo $cat['title']; ?></h3>
                    <p><?php echo $cat['desc']; ?></p>
                    <button class="btn-explore" onclick="checkAccess(event)">Explore <i class="fa-solid fa-arrow-right"></i></button>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="features-bar">
            <div class="feature-item feat-org">
                <div class="feature-icon"><i class="fa-solid fa-file-lines"></i></div>
                <div class="feature-text">
                    <h4>Well Organized</h4>
                    <p>Structured notes</p>
                </div>
            </div>
            <div class="feature-item feat-dl">
                <div class="feature-icon"><i class="fa-solid fa-cloud-arrow-down"></i></div>
                <div class="feature-text">
                    <h4>Easy Download</h4>
                    <p>One click download</p>
                </div>
            </div>
            <div class="feature-item feat-acc">
                <div class="feature-icon"><i class="fa-solid fa-mobile-screen"></i></div>
                <div class="feature-text">
                    <h4>Access Anywhere</h4>
                    <p>Mobile & Desktop ready</p>
                </div>
            </div>
            <div class="feature-item feat-qual">
                <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <div class="feature-text">
                    <h4>Trusted Quality</h4>
                    <p>Handwritten & digital</p>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="container footer-content">
            <div>
                <div class="footer-logo">
                    <i class="fa-solid fa-book-open"></i> EduLib
                </div>
                <p style="font-size: 12px; margin-top: 5px; color: #64748b;">Learn Anytime, Anywhere</p>
            </div>
            <div class="social-links">
                <a href="#" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" class="social-icon"><i class="fa-brands fa-twitter"></i></a>
            </div>
    </footer>     
    <div id="loginAuthModal" class="modal-overlay">
    <div class="modal-card">
        <button class="modal-close-btn" onclick="closeAuthModal()">&times;</button>
        <div class="modal-icon">
            <i class="fa-solid fa-circle-user"></i>
        </div>
        <h3>Login First</h3>
        <p>Please log in or create an account to access, search, and explore our library of study notes.</p>
        <div class="modal-actions">
            <a href="login.php" class="modal-btn btn-signin-modal"><i class="fa-solid fa-right-to-bracket"></i> Login First</a>
            <a href="register.php" class="modal-btn btn-signup-modal"><i class="fa-solid fa-user-plus"></i> Register</a>
        </div>
    </div>
</div>

<script>
    // Pull status directly from your existing PHP variable
    const userIsLoggedIn = <?php echo $isLoggedIn; ?>;

    function checkAccess(event) {
        if (!userIsLoggedIn) {
            event.preventDefault(); // Stop page navigation
            document.getElementById('loginAuthModal').style.display = 'flex'; // Pop up the box beautifully
        } else {
            window.location.href = 'user/dashboard.php';
        }
    }

    function closeAuthModal() {
        document.getElementById('loginAuthModal').style.display = 'none';
    }
</script>   