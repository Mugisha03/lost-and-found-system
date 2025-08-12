<?php 
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Store the current page URL in the session for redirection after login
    $_SESSION['redirect_to'] = $_SERVER['REQUEST_URI'];

    // Redirect to the login page
    header("Location: adminlogin.php");
    exit();
}
 ?>


 <?php 
include 'database.php';

// Check if an action has been triggered (Approve/Reject)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $item_id = $_GET['id'];
    $action = $_GET['action'];

    // If the action is approve, update the status to 'approved'
    if ($action == 'approve') {
        $status = 'approved';
    } 
    // If the action is reject, delete the item from the database
    else if ($action == 'reject') {
        $status = 'rejected';
        $query = "DELETE FROM found_items WHERE id = $item_id";
        $conn->query($query);
    }

    // Update the status to 'approved' or 'rejected'
    if ($action == 'approve') {
        $query = "UPDATE found_items SET status = 'approved' WHERE id = $item_id";
        $conn->query($query);
    }

    // Redirect to the admin panel to see the changes
    header('Location: admin.php');
    exit;
}

// Query to fetch pending items for approval
$sql = "SELECT * FROM found_items WHERE status = 'pending' ORDER BY date_found DESC";
$result = $conn->query($sql);


  ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Admin - Claimed Items</title>

    <style>
       :root {
    --primary-color: #366388;
    --secondary-color: #2c3e50;
    --success-color: #28a745;
    --danger-color: #dc3545;
    --text-color: #333;
    --light-bg: #f9f9f9;
    --white: #fff;
    --border-color: #ddd;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: var(--light-bg);
    color: var(--text-color);
    line-height: 1.6;
    min-height: 100vh;
}

header {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    width: 220px;
    background-color: var(--secondary-color);
    color: var(--white);
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    padding: 0;
    box-shadow: 2px 0 8px rgba(0,0,0,0.07);
    z-index: 1000;
}

.logo {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--primary-color);
    background: var(--white);
    width: 100%;
    padding: 1.2rem 1.5rem;
    box-sizing: border-box;
    border-bottom: 1px solid var(--border-color);
}

.nav-menu {
    display: flex;
    flex-direction: column;
    gap: 0;
    width: 100%;
    margin-top: 1rem;
}

.nav-menu a {
    color: var(--white);
    text-decoration: none;
    font-weight: 500;
    padding: 1rem 2rem;
    border-left: 4px solid transparent;
    display: flex;
    align-items: center;
    transition: background 0.2s, border-color 0.2s;
    position: relative;
    font-size: 1rem;
}

.nav-menu a.active,
.nav-menu a:hover {
    background: var(--primary-color);
    border-left: 4px solid var(--success-color);
    color: var(--white);
}

.nav-menu a::before {
    font-family: "Font Awesome 6 Free";
    font-weight: 900;
    margin-right: 1rem;
    width: 20px;
    display: inline-block;
    text-align: center;
}

.nav-menu a[href*="admin.php"]::before { content: "\f0e4"; } /* dashboard */
.nav-menu a[href*="admin_claims.php"]::before { content: "\f0c5"; } /* claims */
.nav-menu a[href*="approved_claimed_items.php"]::before { content: "\f058"; } /* approved */
.nav-menu a[href*="rejected_claims.php"]::before { content: "\f057"; } /* rejected */
.nav-menu a[href*="approved_found_items.php"]::before { content: "\f1bc"; } /* found */
.nav-menu a[href*="lost_item_list.php"]::before { content: "\f02d"; } /* lost */
.nav-menu a[href*="returned_items.php"]::before { content: "\f0e2"; } /* returned */
.nav-menu a[href*="admin_report.php"]::before { content: "\f15c"; } /* report */

.header-buttons {
    margin-top: auto;
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: stretch;
    padding: 1rem 2rem;
    gap: 1rem;
    background: var(--white);
    border-top: 1px solid var(--border-color);
}

.login-btn {
    padding: 0.5rem 1rem;
    background-color: var(--primary-color);
    color: var(--white);
    border-radius: 4px;
    text-decoration: none;
    transition: background-color 0.3s ease;
    border: none;
    font-size: 1rem;
    text-align: center;
}

.login-btn:hover {
    background-color: var(--secondary-color);
    text-decoration: none;
}

.mobile-menu-btn {
    display: none;
}

.admin-header {
    background-color: var(--primary-color);
    color: var(--white);
    padding: 2rem 1rem 1.5rem 1rem;
    margin-left: 220px;
    margin-top: 0;
    border-radius: 0 0 16px 16px;
    box-shadow: 0 2px 8px rgba(54, 99, 136, 0.10);
}

.admin-header h2 {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 0.5rem;
    font-weight: 700;
    letter-spacing: 1px;
}

.items-container {
    max-width: 1200px;
    margin: 2.5rem auto 2rem;
    padding: 0 1rem;
    margin-left: 220px;
}

.items-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
    gap: 2rem;
}

.item-card {
    background: var(--white);
    border-radius: 14px;
    box-shadow: 0 4px 24px rgba(54, 99, 136, 0.10);
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
    display: flex;
    flex-direction: column;
    min-height: 100%;
}

.item-card:hover {
    transform: translateY(-5px) scale(1.01);
    box-shadow: 0 8px 24px rgba(54, 99, 136, 0.18);
}

.item-image {
    width: 100%;
    height: 200px;
    object-fit: contain;
    background: #f8fafc;
    border-bottom: 1px solid #f0f0f0;
    display: block;
}

.item-details {
    padding: 1.5rem 1.2rem 1.2rem 1.2rem;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.item-name {
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 0.7rem;
}

.item-info {
    margin-bottom: 0.5rem;
    color: var(--text-color);
    font-size: 1rem;
    line-height: 1.4;
}

.item-info i {
    width: 20px;
    color: var(--primary-color);
    margin-right: 6px;
}

.item-actions {
    display: flex;
    gap: 0.7rem;
    margin-top: 1.2rem;
}

.action-btn {
    flex: 1;
    padding: 0.8rem 0;
    border: none;
    border-radius: 6px;
    color: var(--white);
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    text-align: center;
    font-size: 1rem;
    transition: background-color 0.3s, transform 0.2s;
}

.approve-btn {
    background-color: var(--success-color);
}

.approve-btn:hover {
    background-color: #218838;
    transform: translateY(-2px) scale(1.01);
}

.reject-btn {
    background-color: var(--danger-color);
}

.reject-btn:hover {
    background-color: #c82333;
    transform: translateY(-2px) scale(1.01);
}

.no-items {
    text-align: center;
    padding: 2rem;
    background: var(--white);
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.07);
    margin-top: 2rem;
}

.no-items i {
    font-size: 3rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

/* Responsive */
@media (max-width: 900px) {
    header {
        width: 60px;
    }
    .logo {
        font-size: 1.2rem;
        padding: 1.2rem 0.5rem;
        text-align: center;
    }
    .nav-menu a span {
        display: none;
    }
    .nav-menu a {
        justify-content: center;
        padding: 1rem 0.5rem;
    }
    .header-buttons {
        padding: 1rem 0.5rem;
    }
    .admin-header, .items-container {
        margin-left: 60px;
    }
}

@media (max-width: 600px) {
    header {
        position: fixed;
        left: -220px;
        width: 220px;
        transition: left 0.2s;
    }
    header.open {
        left: 0;
    }
    .admin-header, .items-container {
        margin-left: 0;
    }
    .mobile-menu-btn {
        display: block;
        position: fixed;
        top: 1rem;
        left: 1rem;
        background: var(--primary-color);
        color: var(--white);
        border: none;
        font-size: 1.5rem;
        z-index: 2000;
        border-radius: 4px;
        padding: 0.5rem 0.7rem;
    }
}
    </style>
</head>
	<body>

        <!-- Header -->
    <header>
    <div class="logo">MKU Lost and Found</div>
    <nav class="nav-menu">
        <a href="admin.php" class="active">Dashboard</a>
            <a href="admin_claims.php">Pending Claims</a>
            <a href="approved_claimed_items.php">Approved</a>
            <a href="rejected_claims.php">Rejected</a>
            <a href="approved_found_items.php">Found Items</a>
            <a href="lost_item_list.php">Lost Reports</a>
            <a href="returned_items.php">Returned Items</a>
            <a href="admin_report.php">Reports</a>
    </nav>
    <div class="header-buttons">
        <a href="logout.php" class="login-btn">Log Out</a>
        <button class="mobile-menu-btn">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</header>

 <div class="admin-header">
        <h2><i class="fas fa-user-shield"></i> Admin Panel - MKU Lost and Found</h2>
    </div>


    <div class="items-container">
        <?php if ($result->num_rows > 0): ?>
            <div class="items-grid">
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="item-card">
                        <?php if (!empty($row['photo'])): ?>
                            <img src="<?= htmlspecialchars($row['photo']) ?>" alt="Item Photo" class="item-image">
                        <?php else: ?>
                            <div class="item-image" style="background: #eee; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-image" style="font-size: 3rem; color: #999;"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="item-details">
                            <h3 class="item-name"><?= htmlspecialchars($row['item_name']) ?></h3>
                            
                            <p class="item-info">
                                <i class="fas fa-info-circle"></i>
                                <?= htmlspecialchars($row['description']) ?>
                            </p>
                            
                            <p class="item-info">
                                <i class="fas fa-calendar"></i>
                                <?= htmlspecialchars($row['date_found']) ?>
                            </p>
                            
                            <p class="item-info">
                                <i class="fas fa-map-marker-alt"></i>
                                <?= htmlspecialchars($row['location_found']) ?>
                            </p>
                            
                            <p class="item-info">
                                <i class="fas fa-phone"></i>
                                <?= htmlspecialchars($row['contact_info']) ?>
                            </p>

                            <div class="item-actions">
                                <a href="?action=approve&id=<?= $row['id'] ?>" class="action-btn approve-btn">
                                    <i class="fas fa-check"></i> Approve
                                </a>
                                <a href="?action=reject&id=<?= $row['id'] ?>" class="action-btn reject-btn">
                                    <i class="fas fa-times"></i> Reject
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-items">
                <i class="fas fa-inbox"></i>
                <h3>No Items Found</h3>
                <p>There are no pending items to approve at the moment.</p>
            </div>
        <?php endif; ?>
    </div>


    <script type="text/javascript">
      // Sidebar toggle for mobile
const sidebar = document.querySelector('header');
const toggleBtn = document.querySelector('.mobile-menu-btn');
toggleBtn?.addEventListener('click', function() {
    sidebar.classList.toggle('open');
});
// Optional: Close sidebar when clicking outside on mobile
document.addEventListener('click', function(e) {
    if (window.innerWidth <= 600 && sidebar.classList.contains('open')) {
        if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
            sidebar.classList.remove('open');
        }
    }
});
    </script>
</body>

</html>
