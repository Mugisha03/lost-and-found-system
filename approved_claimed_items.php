<?php 
session_start();
require 'database.php';

// Fetch all approved claims
$sql = "SELECT ci.id AS claim_id, ci.status, ci.claim_message, ci.place_lost, ci.student_id_number, ci.proof_photo,
               ci.share_info_consent, ci.witness_name, ci.witness_contact, ci.witness_message,
               ci.returned_status,
               fi.item_name, fi.description, fi.photo, u.username
        FROM claim_items ci
        JOIN found_items fi ON ci.item_id = fi.id
        JOIN user u ON ci.user_id = u.id
        WHERE ci.status = 'Approved'
        ORDER BY ci.created_at DESC";

$result = $conn->query($sql);
 ?>
 <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
 	<title>Approved Claims - Admin Panel</title>
    <link rel="stylesheet" href="styles.css"> <!-- Link to your CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
    margin: 2rem auto;
    padding: 0 1rem;
    margin-left: 220px;
}

.items-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 2rem;
}

.item-card {
    background: var(--card-bg);
    border-radius: 14px;
    box-shadow: var(--shadow);
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
    display: flex;
    flex-direction: column;
    border: 1px solid var(--border-color);
    min-height: 100%;
}

.item-card:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow: 0 8px 32px rgba(54,99,136,0.13), 0 2px 8px rgba(0,0,0,0.06);
}

.item-image {
    width: 100%;
    height: 220px;
    object-fit: contain;
    background: #f4f7fb;
    border-bottom: 1px solid var(--border-color);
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
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--accent-color);
    margin-bottom: 0.7rem;
    letter-spacing: 0.5px;
}

.item-info {
    margin-bottom: 0.5rem;
    color: var(--text-color);
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.item-info i {
    color: var(--primary-color);
    min-width: 22px;
    text-align: center;
    font-size: 1.1em;
}

.item-info a {
    color: var(--primary-color);
    text-decoration: underline;
    font-weight: 500;
}

.item-info a:hover {
    color: var(--accent-color);
}

.item-info strong {
    color: var(--accent-color);
    font-weight: 600;
}

.item-info:last-child {
    margin-bottom: 0;
}

.item-details .item-info[style] {
    background: #f4f7fb !important;
    border-left: 4px solid var(--primary-color);
    padding: 10px 12px !important;
    border-radius: 6px;
    margin-bottom: 0.7rem;
    font-size: 0.98rem;
}

.no-items {
    text-align: center;
    padding: 2.5rem 1rem;
    background: var(--white);
    border-radius: 10px;
    box-shadow: var(--shadow);
    color: #888;
    margin-top: 3rem;
}

.no-items i {
    font-size: 3.5rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

@media (max-width: 900px) {
    .items-grid {
        grid-template-columns: 1fr 1fr;
        gap: 1.2rem;
    }
}
@media (max-width: 600px) {
    .items-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    .item-card {
        max-width: 100%;
        margin: 0 auto;
    }
    h2 {
        font-size: 1.3rem;
    }
}
.returned-highlight {
    background-color: #eafbea;
    border: 2px solid #28a745;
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
        <h2><i class="fas fa-user-shield"></i> Approved Claims</h2>
    </div>

<div class="items-container">
    <?php if ($result->num_rows > 0): ?>
        <div class="items-grid">
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="item-card <?= ($row['returned_status'] === 'Returned') ? 'returned-highlight' : '' ?>">
                    <img src="<?= htmlspecialchars($row['photo']) ?>" class="item-image" alt="Item Photo">

                    <div class="item-details">
                        <h3 class="item-name"><?= htmlspecialchars($row['item_name']) ?></h3>

                        <p class="item-info"><i class="fas fa-user"></i> Claimer: <?= htmlspecialchars($row['username']) ?></p>
                        <p class="item-info"><i class="fas fa-comment"></i> <?= htmlspecialchars($row['claim_message']) ?></p>
                        <p class="item-info"><i class="fas fa-map-pin"></i> Lost At: <?= htmlspecialchars($row['place_lost']) ?></p>
                        <p class="item-info"><i class="fas fa-id-card"></i> Student ID: <?= htmlspecialchars($row['student_id_number']) ?></p>

                        <?php if (!empty($row['proof_photo'])): ?>
                            <p class="item-info"><i class="fas fa-image"></i> 
                                <a href="<?= htmlspecialchars($row['proof_photo']) ?>" target="_blank">View Proof</a>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($row['witness_name'])): ?>
                            <div class="item-info" style="background:#f2f2f2; padding:10px; border-radius:5px;">
                                <strong>👤 Witness Name:</strong> <?= htmlspecialchars($row['witness_name']) ?><br>
                                <strong>📞 Contact:</strong> <?= htmlspecialchars($row['witness_contact']) ?><br>
                                <strong>📝 Message:</strong> <?= nl2br(htmlspecialchars($row['witness_message'])) ?>
                            </div>
                        <?php endif; ?>

                        <p class="item-info"><strong>Allow Info Sharing:</strong> 
                            <?= $row['share_info_consent'] ? '✅ Yes' : '❌ No' ?>
                        </p>

                       <p class="item-info">
    <strong>Status:</strong> <?= htmlspecialchars($row['status']) ?><br>

    <strong>Returned:</strong> 
    <?php if ($row['returned_status'] === 'Returned'): ?>
        <span style="color: green;"><i class="fas fa-check-circle"></i> Returned</span>
    <?php else: ?>
        <form method="POST" action="mark_returned.php" style="margin-top: 0.5rem;">
            <input type="hidden" name="claim_id" value="<?= $row['claim_id'] ?>">
            <button type="submit" style="padding: 6px 12px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Mark as Returned
            </button>
        </form>
    <?php endif; ?>
</p>

                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div style="text-align: center; margin-top: 50px;">
            <i class="fas fa-inbox" style="font-size: 50px; color: gray;"></i>
            <h3>No approved claims yet.</h3>
        </div>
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