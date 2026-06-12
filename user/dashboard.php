<?php
session_start();
require_once __DIR__ . '/../includes/db.php'; // Adjusted path if nested deeply

// Kick out if not logged in at all
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
// Capture search term from GET request parameters
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// --- METRIC DATA GATHERING ---
$total_books_stmt = $pdo->query("SELECT COUNT(*) FROM books");
$total_available_books = $total_books_stmt->fetchColumn();

// --- SECURE CONTEXTUAL SEARCH CONTROLLER ---
if (!empty($search_query)) {
    $stmt = $pdo->prepare("SELECT * FROM books WHERE title LIKE ? OR category LIKE ? OR author LIKE ? ORDER BY id DESC");
    $like_term = "%" . $search_query . "%";
    $stmt->execute([$like_term, $like_term, $like_term]);
} else {
    $stmt = $pdo->query("SELECT * FROM books ORDER BY id DESC");
}

$filtered_books = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Learning Terminal - EduLib</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* --- CORE STYLING SCHEME --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: #f8faff; color: #0f172a; display: flex; min-height: 100vh; }
        
        /* --- SIDE NAVIGATION PANEL --- */
        .sidebar { width: 260px; background-color: #ffffff; border-right: 1px solid #e2e8f0; padding: 30px 20px; display: flex; flex-direction: column; justify-content: space-between; }
        .sidebar-brand { font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 40px; display: flex; align-items: center; gap: 8px; }
        .sidebar-brand span { color: #ef4444; }
        .sidebar-brand i { color: #ef4444; }
        .menu-link { display: flex; align-items: center; gap: 12px; padding: 14px; color: #64748b; text-decoration: none; font-weight: 600; border-radius: 12px; margin-bottom: 8px; transition: all 0.2s; }
        .menu-link.active, .menu-link:hover { background-color: #fef2f2; color: #ef4444; }
        
        /* --- MAIN DASHBOARD FRAME --- */
        .main-content { flex: 1; padding: 40px; overflow-y: auto; }
        .top-navbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px; gap: 20px; }
        
        /* --- SEARCH WRAPPER --- */
        .search-container { position: relative; width: 100%; max-width: 450px; }
        .search-container i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 16px; }
        .search-input { width: 100%; padding: 14px 14px 14px 52px; border: 2px solid #e2e8f0; border-radius: 14px; font-size: 14px; outline: none; background-color: #ffffff; transition: all 0.2s; box-shadow: 0 4px 6px rgba(15, 23, 42, 0.01); }
        .search-input:focus { border-color: #ef4444; box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.08); }
        
        .student-profile { display: flex; align-items: center; gap: 12px; }
        .student-avatar { width: 42px; height: 42px; background: #0f172a; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px; }
        
        /* --- BANNER --- */
        .welcome-banner { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white; border-radius: 24px; padding: 35px 40px; margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center; position: relative; overflow: hidden; }
        .welcome-banner::before { content: ''; position: absolute; right: -50px; bottom: -50px; width: 220px; height: 220px; background: rgba(255,255,255,0.03); border-radius: 50%; }
        .banner-text h2 { font-size: 26px; font-weight: 800; margin-bottom: 8px; }
        .banner-text p { color: #94a3b8; font-size: 14px; }
        .counter-badge { background: rgba(255, 255, 255, 0.1); padding: 10px 20px; border-radius: 12px; backdrop-filter: blur(4px); border: 1px solid rgba(255,255,255,0.1); text-align: center; }
        
        /* --- CARDS GRID --- */
        .catalog-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 25px; }
        .book-card { background: #ffffff; border-radius: 20px; padding: 24px; display: flex; flex-direction: column; justify-content: space-between; min-height: 220px; border: 1px solid #e2e8f0; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(15,23,42,0.01); }
        .book-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.06); border-color: #cbd5e1; }
        
        .card-meta-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; }
        .icon-box { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .category-tag { background-color: #f1f5f9; color: #475569; font-size: 11px; font-weight: 700; padding: 5px 12px; border-radius: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        
        .book-title { font-size: 16px; font-weight: 700; color: #0f172a; line-height: 1.4; margin-bottom: 6px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .book-author { font-size: 13px; color: #64748b; margin-bottom: 20px; display: flex; align-items: center; gap: 5px; }
        
        .card-footer-action { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 15px; }
        .file-size { font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase; }
        
        .btn-download { display: inline-flex; align-items: center; gap: 8px; background-color: #ef4444; color: white; padding: 10px 18px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; transition: background 0.2s; border: none; cursor: pointer; }
        .btn-download:hover { background-color: #dc2626; }
        
        .empty-state { grid-column: 1 / -1; text-align: center; padding: 60px 20px; color: #64748b; }
        .empty-state i { font-size: 45px; color: #cbd5e1; margin-bottom: 15px; }
        
        @media(max-width: 640px) { .top-navbar { flex-direction: column-reverse; align-items: unset; } .search-container { max-width: 100%; } .welcome-banner { flex-direction: column; align-items: flex-start; gap: 20px; } }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div>
            <div class="sidebar-brand"><i class="fa-solid fa-book-open"></i>Edu<span>Lib</span></div>
            <nav>
                <a href="dashboard.php" class="menu-link active"><i class="fa-solid fa-graduation-cap"></i> Resource Vault</a>
                <a href="#" class="menu-link" onclick="alert('Personal Bookshelf Feature Coming Soon!')"><i class="fa-solid fa-bookmark"></i> My Saved Notes</a>
            </nav>
        </div>
        <a href="../logout.php" class="menu-link" style="margin-bottom: 0; color: #ef4444;"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</a>
    </aside>

    <main class="main-content">
        <header class="top-navbar">
            <div class="search-container">
                <form action="dashboard.php" method="GET">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="search" class="search-input" placeholder="Search by title, subject stream, or author..." value="<?php echo htmlspecialchars($search_query); ?>">
                </form>
            </div>
            
            <div class="student-profile">
                <div style="text-align: right;">
                    <h4 style="font-size: 14px; font-weight: 700;">Student Workspace</h4>
                    <p style="font-size: 12px; color: #64748b;">Active Profile</p>
                </div>
                <div class="student-avatar">ST</div>
            </div>
        </header>

        <section class="welcome-banner">
            <div class="banner-text">
                <h2>Welcome to Your Study Terminal</h2>
                <p>Browse or search curated study notes uploaded directly by system instructors.</p>
            </div>
            <div class="counter-badge">
                <div style="font-size: 18px; font-weight: 800;"><?php echo $total_available_books; ?></div>
                <div style="font-size: 11px; color: #94a3b8; text-transform: uppercase; font-weight: 600; margin-top: 2px;">Total Books</div>
            </div>
        </section>

        <section class="catalog-grid">
            <?php if(count($filtered_books) > 0): ?>
                <?php foreach($filtered_books as $book): ?>
                    <div class="book-card">
                        <div>
                            <div class="card-meta-top">
                                <div class="icon-box" style="background-color: <?php echo $book['accent_color']; ?>15; color: <?php echo $book['accent_color']; ?>;">
                                    <i class="<?php echo htmlspecialchars($book['icon_class']); ?>"></i>
                                </div>
                                <span class="category-tag"><?php echo htmlspecialchars($book['category']); ?></span>
                            </div>
                            
                            <h3 class="book-title"><?php echo htmlspecialchars($book['title']); ?></h3>
                            <div class="book-author">
                                <i class="fa-solid fa-chalkboard-user"></i> By <?php echo htmlspecialchars($book['author']); ?>
                            </div>
                        </div>
                        
                        <div class="card-footer-action">
                            <span class="file-size"><?php echo htmlspecialchars($book['file_size']); ?></span>
                            
                            <a href="../uploads/<?php echo htmlspecialchars($book['file_path']); ?>" 
                               download="<?php echo htmlspecialchars($book['title']); ?>.pdf" 
                               class="btn-download">
                                <i class="fa-solid fa-cloud-arrow-down"></i> Download
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fa-solid fa-book-open-reader"></i>
                    <h3>No Reference Materials Found</h3>
                    <p style="font-size: 14px; margin-top: 5px;">We couldn't find matching books for "<strong><?php echo htmlspecialchars($search_query); ?></strong>". Try searching for a subject like 'Programming' or 'History'.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>

</body>
</html>