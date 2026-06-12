<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us & Contact - EduLib</title>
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
        html{
            scroll-behavior:smooth;
        }

        body {
            background-color: #f8faff;
            color: #1e293b;
            scroll-behavior: smooth; /* Enables smooth scrolling when clicking links */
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

        /* --- NAVBAR --- */
        header {
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            position: sticky;
            top: 0;
            z-index: 1000;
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
            font-weight: 700;
            color: #0f172a;
        }

        .logo span { color: #ef4444; }
        .logo i { color: #ef4444; font-size: 28px; }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 30px;
            font-weight: 600;
            color: #475569;
        }

        .nav-links li a {
            display: flex;
            align-items: center;
            gap: 8px;
            transition: color 0.2s;
        }

        .nav-links li a:hover, .nav-links li.active a {
            color: #ef4444;
        }

        .nav-buttons {
            display: flex;
            gap: 15px;
        }

        .btn-login {
            padding: 10px 24px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-weight: 600;
            background: transparent;
            cursor: pointer;
        }

        /* --- SHARED SECTION TITLES --- */
        .section-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #0f172a;
        }

        .section-subtitle {
            font-size: 16px;
            color: #64748b;
            margin-bottom: 50px;
        }

        /* --- ABOUT US SECTION --- */
        .about-section {
            padding: 80px 0;
            text-align: center;
        }

        .about-grid {
            display: flex;
            align-items: center;
            gap: 50px;
            text-align: left;
            margin-top: 20px;
        }

        .about-img {
            flex: 1;
            max-width: 450px;
            border-radius: 20px;
        }

        .about-text {
            flex: 1;
        }

        .about-text h3 {
            font-size: 24px;
            color: #1e1b4b;
            margin-bottom: 15px;
        }

        .about-text p {
            color: #475569;
            line-height: 1.7;
            margin-bottom: 20px;
            font-size: 16px;
        }

        /* --- CONTACT SECTION --- */
        .contact-section {
            background-color: #ffffff;
            padding: 80px 0;
            text-align: center;
            border-top: 1px solid #f1f5f9;
        }

        .contact-grid {
            display: flex;
            gap: 40px;
            text-align: left;
        }

        /* Contact Details Card */
        .contact-info {
            flex: 1;
            background-color: #f8faff;
            padding: 40px;
            border-radius: 20px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-icon {
            width: 50px;
            height: 50px;
            background-color: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .info-text h4 {
            font-size: 16px;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .info-text p {
            color: #64748b;
            font-size: 14px;
        }

        /* Contact Form Card */
        .contact-form-container {
            flex: 1.5;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background-color: #f8faff;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            border-color: #ef4444;
        }

        .btn-submit {
            background-color: #ef4444;
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 15px;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }

        /* --- FOOTER --- */
        footer {
            background-color: #0f172a;
            color: #cbd5e1;
            padding: 40px 0;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 22px;
            font-weight: 700;
            color: white;
        }

        .footer-logo i { color: #ef4444; }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            background-color: #1e293b;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .copyright {
            font-size: 14px;
            color: #64748b;
        }

        /* Responsive Breakpoints */
        @media (max-width: 768px) {
            .about-grid, .contact-grid {
                flex-direction: column;
            }
            .about-img {
                margin: 0 auto;
            }
            .nav-links, .nav-buttons { display: none; }
        }
    </style>
</head>
<body>

    <header>
        <div class="container navbar">
            <a href="index.php" class="logo">
                <i class="fa-solid fa-book-open"></i> Edu<span>Lib</span>
            </a>
            <ul class="nav-links">
                <li><a href="index.php"><i class="fa-solid fa-house"></i> Home</a></li>
                <li class="active"><a href="#about"><i class="fa-solid fa-circle-info"></i> About Us</a></li>
                <li><a href="#contact"><i class="fa-solid fa-envelope"></i> Contact</a></li>
            </ul>
            <div class="nav-buttons">
                <button class="btn-login"><a href="login.php"><i class="fa-solid fa-user"></i> Login</a></button>
            </div>
        </div>
    </header>

    <section id="about" class="container about-section">
        <h2 class="section-title">About Our Platform</h2>
        <p class="section-subtitle">Empowering students with structured information to excel in their education.</p>
        
        <div class="about-grid">
            <img src="https://illustrations.popsy.co/amber/digital-nomad.svg" alt="About Us Art" class="about-img">
            
            <div class="about-text">
                <h3>Our Mission</h3>
                <p>EduLib was founded with a single goal in mind: to make education accessible, simplified, and structural. We understand how overwhelming it can be to shift through messy data and scattered resources while studying for exams or trying to learn complex subjects.</p>
                <p>We provide a space where high-quality, cleanly curated study materials across programming, science, mathematics, and history are arranged seamlessly so you can focus entirely on gaining real-world skills.</p>
                <h3>Contributors</h3>
                <ul style=line-height:30px;>
                    <li>Ayush Kumar Sahoo</li>
                    <li>Debasish Hembram</li>
                    <li>Faiz Anwar</li>
                    <li>Gopal Kishan Panda</li>
                    <li>Nirmal Tanty</li>
                    <li>Satyajit Sahoo</li>
                </ul>    
            </div>
        </div>
    </section>

    <section id="contact" class="contact-section">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>
            <p class="section-subtitle">Have questions or want to contribute notes? Send us a message.</p>
            
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="info-item">
                        <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
                        <div class="info-text">
                            <h4>Email Address</h4>
                            <p>support@edulib.com</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fa-solid fa-phone"></i></div>
                        <div class="info-text">
                            <h4>Phone Number</h4>
                            <p>+91 98765 43210</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
                        <div class="info-text">
                            <h4>Our Location</h4>
                            <p>Odisha, India</p>
                        </div>
                    </div>
                </div>

                <div class="contact-form-container">
                    <form action="about.php" method="POST">
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea id="message" name="message" rows="5" class="form-control" placeholder="Write your message here..." required></textarea>
                        </div>
                        <button type="submit" class="btn-submit">Send Message <i class="fa-solid fa-paper-plane" style="margin-left: 5px;"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container footer-content">
            <div>
                <div class="footer-logo">
                    <i class="fa-solid fa-book-open"></i> EduLib
                </div>
            </div>
            <div class="social-links">
                <a href="#" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" class="social-icon"><i class="fa-brands fa-twitter"></i></a>
            </div>
            <div class="copyright">
                &copy; <?php echo date("Y"); ?> EduLib. All Rights Reserved.
            </div>
        </div>
    </footer>
    <script>
    // Get all navigation links
    const navLinks = document.querySelectorAll('.nav-links li');

    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            // Remove 'active' class from all links
            navLinks.forEach(item => item.classList.remove('active'));
            // Add 'active' class to the clicked link
            this.classList.add('active');
        });
    });
</script>

</body>
</html>