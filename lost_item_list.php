<?php 
require 'auth.php';
require 'database.php';

// Fetch lost items with user info
$stmt = $conn->prepare("SELECT li.*, u.username FROM lost_items li JOIN user u ON li.user_id = u.id ORDER BY date_lost DESC");
$stmt->execute();
$result = $stmt->get_result();
 ?>
 <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
 	<title>Reported Lost Items</title>
 	<link rel="stylesheet" href="style.css">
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

.main-content {
    margin-left: 220px; /* Same as sidebar width */
    padding: 2rem 2rem 2rem 2rem;
    min-height: 100vh;
    background: var(--light-bg);
    transition: margin-left 0.3s;
}

@media (max-width: 900px) {
    .main-content {
        margin-left: 0;
        padding: 1rem;
    }
    .admin-header {
        margin-left: 0;
        border-radius: 0;
    }
}

.table-container {
    margin-top: 2rem;
    overflow-x: auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(54,99,136,0.07);
    padding: 1rem;
}

table {
    min-width: 600px;
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(54,99,136,0.07);
}

tbody tr:hover td {
    background: #eaf3fa;
    transition: background 0.2s;
}

@media (max-width: 700px) {
    .table-container {
        padding: 0.5rem;
    }
    table {
        min-width: 400px;
        font-size: 0.95rem;
    }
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
    margin: 2.5rem auto 0 auto;
    padding: 0 1rem 2rem 1rem;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 2rem;
    margin-left: 220px;
}

.item-card {
    background: var(--card-bg);
    border-radius: 14px;
    box-shadow: var(--shadow);
    border: 1px solid var(--border-color);
    padding: 0 0 1.2rem 0;
    display: flex;
    flex-direction: column;
    transition: transform 0.18s, box-shadow 0.18s;
    min-height: 100%;
}

.item-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow: 0 8px 32px rgba(54,99,136,0.13), 0 2px 8px rgba(0,0,0,0.06);
}

.item-card img {
    width: 100%;
    height: 210px;
    object-fit: contain;
    background: #f4f7fb;
    border-radius: 14px 14px 0 0;
    border-bottom: 1px solid var(--border-color);
    margin-bottom: 0.8rem;
}

.item-name {
    font-size: 1.18rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
    padding: 0 1.1rem;
    letter-spacing: 0.5px;
}

.item-description {
    font-size: 1rem;
    color: #555;
    margin-bottom: 0.7rem;
    padding: 0 1.1rem;
}

.item-meta {
    font-size: 0.98rem;
    color: #888;
    margin-bottom: 0.5rem;
    padding: 0 1.1rem;
}

.location_found {
    font-size: 0.98rem;
    color: var(--secondary-color);
    background: #f4f7fb;
    border-left: 4px solid var(--primary-color);
    border-radius: 6px;
    padding: 8px 1.1rem;
    margin: 0 1.1rem;
    margin-bottom: 0.5rem;
    font-weight: 500;
}

@media (max-width: 900px) {
    .items-container {
        grid-template-columns: 1fr 1fr;
        gap: 1.2rem;
    }
    .admin-header h2 {
        font-size: 1.4rem;
    }
}
@media (max-width: 600px) {
    .items-container {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    .item-card {
        max-width: 100%;
        margin: 0 auto;
    }
    .admin-header {
        padding: 1.2rem 0.5rem 1rem 0.5rem;
        margin-top: 4.5rem;
    }
    header {
        padding: 0.7rem 2%;
    }
    .logo {
        font-size: 1.1rem;
    }
}
    </style>
 </head>
 <body>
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
    </div>
</header>

<div class="admin-header">
    <h2><i class="fas fa-search"></i> Reported Lost Items</h2>
</div>

<div class="items-container">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="item-card">
                <img src="<?= htmlspecialchars($row['photo']) ?>" alt="Lost Item Photo">
                <div class="item-name"><?= htmlspecialchars($row['item_name']) ?></div>
                <div class="item-description"><?= htmlspecialchars($row['description']) ?></div>
                <div class="item-meta"><strong>Date Lost:</strong> <?= htmlspecialchars($row['date_lost']) ?></div>
                <div class="item-meta"><strong>Lost By:</strong> <?= htmlspecialchars($row['username']) ?></div>
                <div class="location_found"><?= htmlspecialchars($row['place_lost']) ?></div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center;">No lost items reported yet.</p>
    <?php endif; ?>
</div>

</body>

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
 </html>