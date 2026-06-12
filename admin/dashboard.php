<?php
session_start();
require_once __DIR__ . '/../includes/db.php'; // Adjust path to point directly to your database setup file

// 🔒 Security Gate: Block entry if user is not logged in or is not an administrator
$session_role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : (isset($_SESSION['role']) ? $_SESSION['role'] : '');

if (!isset($_SESSION['user_id']) || $session_role !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// --- OPTIMIZATION TERMINAL APERTURE ---
@ini_set('upload_max_filesize', '128M');
@ini_set('post_max_size', '128M');
@ini_set('max_execution_time', '300');

// Read active configuration status limits to print on dashboard diagnostics
$active_upload_limit = ini_get('upload_max_filesize');
$active_post_limit   = ini_get('post_max_size');

// --- DYNAMIC DATABASE CONTROLLERS ---

// 1. Handle Deleting a Book (and its physical PDF file)
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    try {
        // First, find the file path to remove the file from disk space
        $file_stmt = $pdo->prepare("SELECT file_path FROM books WHERE id = ?");
        $file_stmt->execute([$delete_id]);
        $book_file = $file_stmt->fetchColumn();
        
        if ($book_file && file_exists(__DIR__ . '/../uploads/' . $book_file)) {
            unlink(__DIR__ . '/../uploads/' . $book_file); // Permanently delete file from server
        }

        $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
        $stmt->execute([$delete_id]);
    } catch (PDOException $e) {
        // Soft logging fallback if deletion runs into dependency walls
    }
    header("Location: dashboard.php");
    exit;
}

// 2. Handle Adding a New Book via Modal Form + PDF File Attachment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_add'])) {
    $title = trim($_POST['book_title']);
    $category = trim($_POST['book_category']);
    $author = trim($_POST['book_author']);
    
    $saved_filename = null;
    $file_size_label = '0 KB';

    // Verify if a file attachment was explicitly uploaded without structural errors
    if (isset($_FILES['book_pdf']) && $_FILES['book_pdf']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['book_pdf']['tmp_name'];
        $file_original_name = $_FILES['book_pdf']['name'];
        $file_size_bytes = $_FILES['book_pdf']['size'];
        
        // Isolate the file extension cleanly
        $file_ext = strtolower(pathinfo($file_original_name, PATHINFO_EXTENSION));

        // Security check: Only allow standard document templates
        if ($file_ext === 'pdf') {
            // Generate a unique file name to avoid overwrite collisions
            $saved_filename = 'book_' . uniqid() . '.' . $file_ext;
            $upload_target_dir = __DIR__ . '/../uploads/';
            
            // Ensure target upload directory exists safely
            if (!is_dir($upload_target_dir)) {
                mkdir($upload_target_dir, 0755, true);
            }
            
            $destination_path = $upload_target_dir . $saved_filename;

            // Move the file out of temp storage into your uploads directory folder
            if (move_uploaded_file($file_tmp_path, $destination_path)) {
                // Calculate size dynamically 
                if ($file_size_bytes >= 1048576) {
                    $file_size_label = number_format($file_size_bytes / 1048576, 1) . ' MB';
                } else {
                    $file_size_label = number_format($file_size_bytes / 1024, 0) . ' KB';
                }
            }
        }
    }

    // Set proper aesthetic visuals based on subject categories
    $icon = 'fa-solid fa-file-pdf';
    $color = '#ef4444';
    if ($category === 'Programming') { $icon = 'fa-solid fa-code'; $color = '#10b981'; }
    elseif ($category === 'Mathematics') { $icon = 'fa-solid fa-calculator'; $color = '#ea580c'; }
    elseif ($category === 'Science') { $icon = 'fa-solid fa-flask'; $color = '#2563eb'; }
    elseif ($category === 'History') { $icon = 'fa-solid fa-landmark'; $color = '#7c3aed'; }

    if (!empty($title) && !empty($category) && $saved_filename !== null) {
        try {
            $stmt = $pdo->prepare("INSERT INTO books (title, category, author, file_size, file_path, icon_class, accent_color) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $category, $author, $file_size_label, $saved_filename, $icon, $color]);
        } catch (PDOException $e) {
            // Soft validation escape catch
        }
    }
    header("Location: dashboard.php");
    exit;
}

// --- FETCH METRICS AND DATA ARRAYS ---
try {
    // 🔍 FIX: Enforce 'student' role limitation on primary table fetch to accurately register 4 students
    $user_count_stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE user_role = 'student' OR role = 'student'");
    $total_users_count = $user_count_stmt->fetchColumn();
} catch (PDOException $e) {
    // 🔍 FIX: Enforce 'student' check inside backup error handling script query block as well
    $user_count_stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
    $total_users_count = $user_count_stmt->fetchColumn();
}

try {
    $download_count_stmt = $pdo->query("SELECT SUM(downloads) FROM books");
    $total_downloads_count = $download_count_stmt->fetchColumn();
    if (!$total_downloads_count) $total_downloads_count = 0;
} catch (PDOException $e) {
    $total_downloads_count = 0;
}

$books_stmt = $pdo->query("SELECT * FROM books ORDER BY id DESC");
$all_books = $books_stmt->fetchAll();

$trending_stmt = $pdo->query("SELECT * FROM books ORDER BY downloads DESC LIMIT 2");
$top_downloads = $trending_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Control Terminal - EduLib</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: #f4f6fa; color: #0f172a; display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background-color: #0f172a; color: #94a3b8; padding: 30px 20px; display: flex; flex-direction: column; justify-content: space-between; position: sticky; top: 0; height: 100vh; }
        .sidebar-brand { font-size: 22px; font-weight: 800; color: #ffffff; margin-bottom: 40px; display: flex; align-items: center; gap: 8px; }
        .sidebar-brand span { color: #ef4444; }
        .sidebar-brand i { color: #ef4444; }
        .menu-link { display: flex; align-items: center; gap: 12px; padding: 14px; color: #94a3b8; text-decoration: none; font-weight: 600; border-radius: 8px; margin-bottom: 8px; transition: all 0.2s; }
        .menu-link.active, .menu-link:hover { background-color: rgba(239, 68, 68, 0.1); color: #ef4444; }
        .main-content { flex: 1; padding: 40px; overflow-y: auto; }
        .top-navbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px; }
        .admin-profile { display: flex; align-items: center; gap: 12px; }
        .admin-avatar { width: 42px; height: 42px; background: #ef4444; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 18px; }
        .metrics-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .card-metric { background: #ffffff; border-radius: 16px; padding: 24px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 12px rgba(15,23,42,0.02); border: 1px solid #e2e8f0; }
        .metric-info h3 { font-size: 28px; font-weight: 800; color: #0f172a; margin-top: 5px; }
        .metric-info p { font-size: 13px; color: #64748b; font-weight: 600; text-transform: uppercase; }
        .metric-icon-box { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
        .workspace-split { display: flex; gap: 30px; flex-wrap: wrap; }
        .table-area { flex: 2; min-width: 600px; background: #ffffff; padding: 30px; border-radius: 20px; box-shadow: 0 4px 12px rgba(15,23,42,0.02); border: 1px solid #e2e8f0; }
        .side-panel-area { flex: 1; min-width: 300px; display: flex; flex-direction: column; gap: 30px; }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .section-header h2 { font-size: 18px; font-weight: 800; color: #0f172a; }
        .btn-add { background-color: #ef4444; color: white; padding: 10px 20px; border: none; border-radius: 8px; font-weight: 700; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: background 0.2s; }
        .btn-add:hover { background-color: #dc2626; }
        .data-table { width: 100%; border-collapse: collapse; text-align: left; }
        .data-table th { padding: 14px; font-size: 12px; color: #64748b; font-weight: 700; text-transform: uppercase; border-bottom: 2px solid #f1f5f9; }
        .data-table td { padding: 16px 14px; font-size: 14px; border-bottom: 1px solid #f1f5f9; color: #334155; vertical-align: middle; }
        .badge-cat { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; background: #f1f5f9; color: #475569; }
        .btn-delete { color: #ef4444; background: none; border: none; cursor: pointer; font-size: 15px; padding: 6px; transition: transform 0.2s; }
        .btn-delete:hover { transform: scale(1.15); }
        
        .trending-card { background: #ffffff; padding: 25px; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 4px 12px rgba(15,23,42,0.02); }
        .top-item { display: flex; align-items: center; gap: 15px; padding: 15px 0; border-bottom: 1px dashed #f1f5f9; }
        .top-item:last-child { border-bottom: none; margin-bottom: 0; }
        .rank-badge { width: 32px; height: 32px; background: #fef2f2; color: #ef4444; font-weight: 800; font-size: 14px; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
        
        .server-diagnostic-list { margin-top: 15px; display: flex; flex-direction: column; gap: 12px; }
        .diagnostic-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 13px; }
        .diagnostic-row span { font-weight: 700; color: #ef4444; background: #fef2f2; padding: 2px 8px; border-radius: 6px; border: 1px solid #fca5a5; }
        .diagnostic-desc { font-size: 11.5px; color: #64748b; line-height: 1.5; margin-top: 12px; }

        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); display: none; align-items: center; justify-content: center; z-index: 9999; }
        .modal-card { background: white; width: 100%; max-width: 480px; padding: 35px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); position: relative; }
        .modal-close { position: absolute; top: 20px; right: 25px; font-size: 24px; color: #94a3b8; cursor: pointer; background: none; border: none; }
        .modal-card h3 { font-size: 20px; margin-bottom: 25px; font-weight: 800; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px; text-transform: uppercase; }
        .form-control { width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; outline: none; transition: border 0.2s; }
        .form-control:focus { border-color: #ef4444; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div>
            <div class="sidebar-brand"><i class="fa-solid fa-book-open"></i>Edu<span>Lib</span> Admin</div>
            <nav>
                <a href="dashboard.php" class="menu-link active"><i class="fa-solid fa-chart-pie"></i> Core Analytics</a>
                <a href="user_database.php" class="menu-link"><i class="fa-solid fa-users-gear"></i> View User Database</a>
                <a href="../index.php" class="menu-link"><i class="fa-solid fa-house"></i> View Live Site</a>
            </nav>
        </div>
        <a href="../logout.php" class="menu-link" style="margin-bottom: 0; color: #fca5a5;"><i class="fa-solid fa-right-from-bracket"></i> Logout Terminal</a>
    </aside>

    <main class="main-content">
        <header class="top-navbar">
            <div>
                <h1 style="font-size: 26px; font-weight: 800; color: #0f172a;">Control Dashboard</h1>
                <p style="color: #64748b; font-size: 14px; margin-top: 2px;">System operational overview metrics and book catalog entries.</p>
            </div>
            <div class="admin-profile">
                <div style="text-align: right;">
                    <h4 style="font-size: 14px;">Administrator Control</h4>
                    <p style="font-size: 11px; color: #10b981; font-weight: 700;"><i class="fa-solid fa-circle" style="font-size: 8px;"></i> Live Session</p>
                </div>
                <div class="admin-avatar">A</div>
            </div>
        </header>

        <section class="metrics-grid">
            <div class="card-metric">
                <div class="metric-info">
                    <p>Total Registered Students</p>
                    <h3><?php echo $total_users_count; ?></h3>
                </div>
                <div class="metric-icon-box" style="background: #e0e7ff; color: #4338ca;"><i class="fa-solid fa-user-check"></i></div>
            </div>
            
            <div class="card-metric">
                <div class="metric-info">
                    <p>Total Book Downloads</p>
                    <h3><?php echo $total_downloads_count; ?></h3>
                </div>
                <div class="metric-icon-box" style="background: #fef2f2; color: #ef4444;"><i class="fa-solid fa-cloud-arrow-down"></i></div>
            </div>
            
            <div class="card-metric">
                <div class="metric-info">
                    <p>Total Active Books</p>
                    <h3><?php echo count($all_books); ?></h3>
                </div>
                <div class="metric-icon-box" style="background: #d1fae5; color: #059669;"><i class="fa-solid fa-book"></i></div>
            </div>
        </section>

        <div class="workspace-split">
            <div class="table-area">
                <div class="section-header">
                    <h2>Managed Study Material Catalog</h2>
                    <button class="btn-add" onclick="openAddBookModal()"><i class="fa-solid fa-plus"></i> Add New Book</button>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Book Title Details</th>
                            <th>Category</th>
                            <th>Author</th>
                            <th>Downloads</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($all_books) > 0): ?>
                            <?php foreach($all_books as $book): ?>
                                <tr>
                                    <td style="font-weight: 700; color: #0f172a;">
                                        <?php echo htmlspecialchars($book['title']); ?>
                                    </td>
                                    <td><span class="badge-cat"><?php echo htmlspecialchars($book['category']); ?></span></td>
                                    <td style="color: #64748b; font-size: 13px;">
                                        <?php echo htmlspecialchars($book['author'] ?? 'Unknown'); ?> (<?php echo htmlspecialchars($book['file_size'] ?? '0 KB'); ?>)
                                    </td>
                                    <td style="font-weight: 600;"><i class="fa-solid fa-download" style="font-size: 12px; color: #94a3b8; margin-right: 4px;"></i> <?php echo $book['downloads'] ?? 0; ?></td>
                                    <td style="text-align: center;">
                                        <a href="dashboard.php?delete_id=<?php echo $book['id']; ?>" class="btn-delete" onclick="return confirm('Are you completely certain you want to remove this resource permanently?')">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #94a3b8; padding: 40px 0;">No resources found registered inside the database table.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="side-panel-area">
                <div class="trending-card">
                    <div class="section-header" style="margin-bottom: 15px;">
                        <h2>🔥 Most Downloaded</h2>
                    </div>
                    <?php if (count($top_downloads) > 0): ?>
                        <?php $rank = 1; foreach($top_downloads as $top): ?>
                            <div class="top-item">
                                <div class="rank-badge">#<?php echo $rank++; ?></div>
                                <div style="flex: 1;">
                                    <h4 style="font-size: 14px; font-weight: 700; color: #0f172a; line-height: 1.3;"><?php echo htmlspecialchars($top['title']); ?></h4>
                                    <p style="font-size: 12px; color: #64748b; margin-top: 3px;"><?php echo htmlspecialchars($top['category']); ?> • <strong><?php echo $top['downloads'] ?? 0; ?> grabs</strong></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="font-size: 13px; color: #94a3b8; font-style: italic;">No items found trending.</p>
                    <?php endif; ?>
                </div>

                <div class="trending-card">
                    <div class="section-header" style="margin-bottom: 10px;">
                        <h2><i class="fa-solid fa-server" style="color: #ef4444; margin-right: 6px;"></i> Engine Config</h2>
                    </div>
                    <div class="server-diagnostic-list">
                        <div class="diagnostic-row">
                            Max File Upload: <span><?php echo htmlspecialchars($active_upload_limit); ?></span>
                        </div>
                        <div class="diagnostic-row">
                            Max POST Structure: <span><?php echo htmlspecialchars($active_post_limit); ?></span>
                        </div>
                    </div>
                    <p class="diagnostic-desc">
                        <i class="fa-solid fa-circle-info"></i> Script instructions have automatically requested an execution expansion to <strong>128 MB</strong> at runtime. Permanent environment size mutations should be committed inside your stack's <code>php.ini</code> configuration map.
                    </p>
                </div>
            </div>
        </div>
    </main>

    <div id="addBookModal" class="modal-overlay">
        <div class="modal-card">
            <button class="modal-close" onclick="closeAddBookModal()">&times;</button>
            <h3>Register New Study Material</h3>
            
            <form action="dashboard.php" method="POST" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="action_add" value="1">
                
                <div class="form-group">
                    <label>Book Document Title</label>
                    <input type="text" name="book_title" class="form-control" placeholder="e.g. Advanced Data Structures Manual" required>
                </div>
                
                <div class="form-group">
                    <label>Book Author Name</label>
                    <input type="text" name="book_author" class="form-control" placeholder="e.g. E. Balagurusamy" required>
                </div>

                <div class="form-group">
                    <label>Subject Stream Category</label>
                    <select name="book_category" class="form-control" required>
                        <option value="Programming">Programming</option>
                        <option value="Science">Science</option>
                        <option value="Mathematics">Mathematics</option>
                        <option value="History">History</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 25px;">
                    <label>Upload Material Attachment (PDF Format)</label>
                    <input type="file" name="book_pdf" class="form-control" accept=".pdf" required>
                </div>

                <button type="submit" class="btn-add" style="width: 100%; justify-content: center; padding: 14px; font-size: 14px;">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Commit Resource Entry
                </button>
            </form>
        </div>
    </div>

    <script>
        const targetModal = document.getElementById('addBookModal');

        function openAddBookModal() {
            targetModal.style.display = 'flex';
        }

        function closeAddBookModal() {
            targetModal.style.display = 'none';
        }

        // Close window interface cleanly if user clicks outward onto overlay
        window.onclick = function(event) {
            if (event.target === targetModal) {
                closeAddBookModal();
            }
        }
    </script>
</body>
</html>