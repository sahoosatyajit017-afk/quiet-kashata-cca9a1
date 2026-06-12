<?php
session_start();
require_once __DIR__ . '/../includes/db.php'; // Adjust path to point directly to your database setup file

// 🔒 Security Gate: Block entry if user is not logged in or is not an administrator
$session_role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : (isset($_SESSION['role']) ? $_SESSION['role'] : '');

if (!isset($_SESSION['user_id']) || $session_role !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$status_msg = "";

// 🗑️ HANDLE PERMANENT DELETION OF A STUDENT USER ACCOUNT
if (isset($_GET['delete_user_id'])) {
    $delete_user_id = intval($_GET['delete_user_id']);

    try {
        // Double Check Verification: Ensure we are only deleting a user who is a student
        $check_stmt = $pdo->prepare("SELECT user_role FROM users WHERE id = ?");
        $check_stmt->execute([$delete_user_id]);
        $user_to_delete = $check_stmt->fetch();

        if ($user_to_delete && $user_to_delete['user_role'] === 'student') {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND user_role = 'student'");
            $stmt->execute([$delete_user_id]);
            $status_msg = "<div class='alert success'><i class='fa-solid fa-circle-check'></i> Student record successfully purged from the registry database.</div>";
        } else {
            $status_msg = "<div class='alert error'><i class='fa-solid fa-triangle-exclamation'></i> Action Denied: Only student accounts can be deleted from this terminal.</div>";
        }
    } catch (PDOException $e) {
        $status_msg = "<div class='alert error'><i class='fa-solid fa-circle-xmark'></i> System Database Error: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

// 🔍 FETCH ONLY REGISTERED STUDENTS FROM THE DATABASE
try {
    $stmt = $pdo->query("SELECT id, username, email, created_at FROM users WHERE user_role = 'user' ORDER BY id DESC");
    $all_students = $stmt->fetchAll();
    $student_count = count($all_students);
} catch (PDOException $e) {
    try {
        $stmt = $pdo->query("SELECT id, username, email, created_at FROM users WHERE role = 'user' ORDER BY id DESC");
        $all_students = $stmt->fetchAll();
        $student_count = count($all_students);
    } catch (PDOException $e2) {
        die("Database connection loss. Error: " . $e2->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Database Registry - EduLib Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: #f4f6fa; color: #0f172a; padding: 40px 20px; }
        
        .container { max-width: 1150px; margin: 0 auto; }
        
        .header-area { display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px; border-bottom: 2px solid #f1f5f9; padding-bottom: 20px; }
        .header-area h1 { font-size: 24px; font-weight: 800; margin: 0; display: flex; align-items: center; gap: 12px; }
        .header-area h1 i { color: #ef4444; }
        
        .btn-back { display: inline-flex; align-items: center; gap: 8px; color: #475569; text-decoration: none; font-size: 13px; font-weight: 700; background: #f1f5f9; padding: 8px 16px; border-radius: 8px; transition: all 0.2s; }
        .btn-back:hover { background: #e2e8f0; color: #0f172a; }

        .metrics-bar { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        @media (max-width: 768px) { .metrics-bar { grid-template-columns: 1fr; } }
        .stat-card { background: white; padding: 20px; border-radius: 14px; border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 16px; box-shadow: 0 4px 10px rgba(15,23,42,0.01); max-width: 350px; }
        .stat-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; background: #e0e7ff; color: #4338ca; }
        .stat-info h4 { font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; }
        .stat-info p { font-size: 22px; font-weight: 800; color: #0f172a; margin-top: 2px; }

        .table-card { background: #ffffff; padding: 30px; border-radius: 20px; box-shadow: 0 4px 12px rgba(15,23,42,0.01); border: 1px solid #e2e8f0; }
        .table-wrapper { overflow-x: auto; }
        
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background-color: #f8fafc; color: #64748b; padding: 14px 16px; font-weight: 700; text-transform: uppercase; font-size: 11.5px; letter-spacing: 0.05em; border-bottom: 2px solid #f1f5f9; }
        td { padding: 16px 16px; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: #334155; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: #f8fafc; }

        .id-badge { background: #f1f5f9; color: #475569; font-weight: 700; padding: 4px 8px; border-radius: 6px; font-size: 12px; }

        .btn-delete { color: #94a3b8; background: none; border: none; cursor: pointer; font-size: 15px; padding: 6px; transition: color 0.2s, transform 0.2s; text-decoration: none; display: inline-block; }
        .btn-delete:hover { color: #ef4444; transform: scale(1.15); }

        .alert { padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; }
        .alert.success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert.error { background: #fef2f2; color: #991b1b; border: 1px solid #fca5a5; }
        .no-data { text-align: center; padding: 40px; color: #94a3b8; font-style: italic; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-area">
        <h1><i class="fa-solid fa-graduation-cap"></i> Student Database Registry</h1>
        <a href="dashboard.php" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <?php echo $status_msg; ?>

    <div class="metrics-bar">
        <div class="stat-card">
            <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
            <div class="stat-info">
                <h4>Total Registered Students</h4>
                <p><?php echo $student_count; ?></p>
            </div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Serial No.</th>
                        <th>Username</th>
                        <th>Email Address</th>
                        <th>Registration Date</th>
                        <th style="text-align: center;">Delete User</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($student_count > 0): ?>
                        <?php $sn = 1; ?>
                        <?php foreach ($all_students as $student): ?>
                            <tr>
                                <td><span class="id-badge">#<?php echo $sn++; ?></span></td>
                                
                                <td><strong><?php echo htmlspecialchars($student['username']); ?></strong></td>
                                
                                <td style="color: #64748b; font-weight: 500;"><?php echo htmlspecialchars($student['email']); ?></td>
                                
                                <td style="color: #64748b; font-size: 13px;">
                                    <?php echo date('d M Y', strtotime($student['created_at'])); ?>
                                </td>
                                
                                <td style="text-align: center;">
                                    <a href="admin_users.php?delete_user_id=<?php echo $student['id']; ?>" 
                                       class="btn-delete" 
                                       onclick="return confirm('Attention! Are you completely sure you want to drop student account record: <?php echo htmlspecialchars($student['username']); ?>? This action is permanent.')"
                                       title="Delete Student Entry">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="no-data">No student records registered inside the database framework.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>