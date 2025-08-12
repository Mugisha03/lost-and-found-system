<?php 
require 'database.php';

// Get summary stats
$totalFound = $conn->query("SELECT COUNT(*) AS total FROM found_items")->fetch_assoc()['total'];
$totalClaims = $conn->query("SELECT COUNT(*) AS total FROM claim_items")->fetch_assoc()['total'];
$pendingClaims = $conn->query("SELECT COUNT(*) AS total FROM claim_items WHERE status = 'Pending'")->fetch_assoc()['total'];
$approvedClaims = $conn->query("SELECT COUNT(*) AS total FROM claim_items WHERE status = 'Approved'")->fetch_assoc()['total'];
$rejectedClaims = $conn->query("SELECT COUNT(*) AS total FROM claim_items WHERE status = 'Rejected'")->fetch_assoc()['total'];
$totalReturned = $conn->query("SELECT COUNT(*) AS total FROM claim_items WHERE returned_status = 'Returned'")->fetch_assoc()['total'];

// Get recent claims
$recentClaims = $conn->query("SELECT ci.*, u.username, fi.item_name FROM claim_items ci
    JOIN user u ON ci.user_id = u.id
    JOIN found_items fi ON ci.item_id = fi.id
    ORDER BY ci.created_at DESC LIMIT 5");
 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="utf-8">
 	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
 	 <title>Admin Report</title>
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
h3 {
    color: #366388;
    margin-top: 2rem;
    margin-bottom: 1rem;
}
.stats {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
    margin-top: 2.5rem;
}
.card {
    flex: 1 1 180px;
    min-width: 200px;
    background: #fff;
    padding: 1.5rem 1.2rem;
    border-radius: 12px;
    border-left: 6px solid #366388;
    box-shadow: 0 4px 16px rgba(54,99,136,0.07), 0 1.5px 4px rgba(0,0,0,0.03);
    font-size: 1.1rem;
    transition: box-shadow 0.2s;
}
.card strong {
    font-size: 1.5rem;
    color: #23406e;
}
.card:hover {
    box-shadow: 0 8px 32px rgba(54,99,136,0.13), 0 2px 8px rgba(0,0,0,0.06);
}

.card i {
    color: var(--primary-color);
    margin-right: 0.5rem;
    font-size: 1.3rem;
    vertical-align: middle;
}

.pdf-btn {
    display: inline-block;
    margin-top: 1.5rem;
    padding: 0.6rem 1.3rem;
    background: var(--primary-color);
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    font-weight: 500;
    box-shadow: 0 2px 8px rgba(220, 53, 69, 0.2);
    text-decoration: none;
    transition: background 0.2s, box-shadow 0.2s;
}
.pdf-btn:hover {
    background: var(--secondary-color);
    box-shadow: 0 4px 16px rgba(220, 53, 69, 0.3);
    text-decoration: none;
}
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(54,99,136,0.07);
}
th, td {
    text-align: left;
    padding: 14px 16px;
    border-bottom: 1px solid #e6eaf0;
}
th {
    background: #366388;
    color: #fff;
    font-weight: 600;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #23406e;
}
tr:last-child td {
    border-bottom: none;
}
tr:nth-child(even) td {
    background: #f4f7fb;
}
@media (max-width: 700px) {
    .stats {
        flex-direction: column;
        gap: 1rem;
    }
    .card {
        min-width: 0;
    }
    th, td {
        padding: 10px 8px;
    }
}

tbody tr:hover td {
    background: #eaf3fa;
    transition: background 0.2s;
}

.badge {
    display: inline-block;
    padding: 0.3em 0.8em;
    border-radius: 12px;
    font-size: 0.95em;
    font-weight: 600;
    color: #fff;
}
.badge-pending { background: #ffc107; color: #333; }
.badge-approved { background: #28a745; }
.badge-rejected { background: #dc3545; }
    </style>
    <script>
        function exportTableToCSV(filename) {
            const rows = document.querySelectorAll("table tr");
            let csvContent = "";
            rows.forEach(row => {
                const cols = row.querySelectorAll("td, th");
                let rowData = Array.from(cols).map(col => '"' + col.innerText + '"').join(",");
                csvContent += rowData + "\n";
            });
            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement("a");
            a.href = url;
            a.download = filename;
            a.click();
            URL.revokeObjectURL(url);
        }
    </script>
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
        <h2>Admin Report</h2>
    </div>

<div class="main-content">

    <div class="stats">
    <div class="card"><i class="fas fa-box-open"></i> Found Items: <strong><?= $totalFound ?></strong></div>
    <div class="card"><i class="fas fa-clipboard-list"></i> Total Claims: <strong><?= $totalClaims ?></strong></div>
    <div class="card"><i class="fas fa-hourglass-half"></i> Pending Claims: <strong><?= $pendingClaims ?></strong></div>
    <div class="card"><i class="fas fa-check-circle"></i> Approved: <strong><?= $approvedClaims ?></strong></div>
    <div class="card"><i class="fas fa-times-circle"></i> Rejected: <strong><?= $rejectedClaims ?></strong></div>
    <div class="card"><i class="fas fa-undo-alt"></i> Returned Items: <strong><?= $totalReturned ?></strong></div>
</div>

   <div class="export-buttons">
    <a href="export_report_pdf.php" class="pdf-btn">
        <i class="fas fa-file-pdf"></i> Export PDF
    </a>
</div>

    <div class="table-container">
    <h3>Recent Claims</h3>
<hr style="margin-bottom: 1.5rem;">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Claimer</th>
                <th>Item Name</th>
                <th>Status</th>
                <th>Date Claimed</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; while ($row = $recentClaims->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['item_name']) ?></td>
                    <td>
                      <span class="badge badge-<?= strtolower($row['status']) ?>">
                        <?= htmlspecialchars($row['status']) ?>
                      </span>
                    </td>
                    <td><?= date('d M Y, H:i', strtotime($row['created_at'])) ?></td>

                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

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