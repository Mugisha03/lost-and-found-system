<?php 
require 'auth.php';
require 'database.php';

$user_id = $_SESSION['user_id'];

// Get selected filter (default: all)
$filter = isset($_GET['status']) ? $_GET['status'] : 'all';

// Build SQL with filter
$sql = "SELECT ci.status, ci.admin_note, ci.created_at,
               ci.place_lost, ci.claim_message, ci.student_id_number,
               ci.proof_photo, fi.item_name, fi.photo AS item_photo, fi.description
        FROM claim_items ci
        JOIN found_items fi ON ci.item_id = fi.id
        WHERE ci.user_id = ?";

if (in_array($filter, ['Approved', 'Rejected', 'Pending'])) {
    $sql .= " AND ci.status = ?";
}

$sql .= " ORDER BY ci.created_at DESC";

$stmt = $conn->prepare($sql);

if (in_array($filter, ['Approved', 'Rejected', 'Pending'])) {
    $stmt->bind_param("is", $user_id, $filter);
} else {
    $stmt->bind_param("i", $user_id);
}

$stmt->execute();
$result = $stmt->get_result();
 ?>

 <!DOCTYPE html>
 <html>
 <head>
 	<meta charset="UTF-8">
     <title>My Claims - Filter by Status</title>
    <link rel="stylesheet" href="style.css">
    <style>
       :root {
    --primary-color: #366388;
    --secondary-color: #2c3e50;
    --text-color: #333;
    --light-bg: #f9f9f9;
    --white: #fff;
    --error-color: #e74c3c;
    --success-color: #27ae60;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: var(--light-bg);
    color: var(--text-color);
    margin: 0;
    padding: 0;
}

header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background-color: var(--white);
    padding: 1rem 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    z-index: 1000;
}

.logo {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--primary-color);
}

nav {
    display: flex;
    gap: 2rem;
}

nav a {
    color: var(--text-color);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s;
}

nav a:hover,
nav a.active {
    color: var(--primary-color);
    font-weight: bold;
}

.login-btn {
    padding: 0.5rem 1rem;
    background-color: var(--primary-color);
    color: var(--white);
    border-radius: 4px;
    text-decoration: none;
    transition: background-color 0.3s;
    border: none;
    font-size: 1rem;
}

.login-btn:hover {
    background-color: var(--secondary-color);
}

.admin-header {
    background-color: var(--primary-color);
    color: var(--white);
    padding: 2rem 1rem 1.5rem 1rem;
    margin-top: 5.5rem;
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

.filter-form {
    text-align: center;
    margin-bottom: 2rem;
}

.filter-form label {
    font-weight: 500;
    color: var(--accent-color);
    margin-right: 0.5rem;
}

.filter-form select {
    padding: 7px 14px;
    border-radius: 6px;
    border: 1px solid var(--border-color);
    font-size: 1rem;
    background: var(--white);
    color: var(--text-color);
    transition: border 0.2s;
}

.filter-form select:focus {
    border: 1.5px solid var(--primary-color);
    outline: none;
}

.claims-container {
    max-width: 800px;
    margin: 0 auto 2rem auto;
}

.claim-card {
    background: var(--card-bg);
    border-radius: 14px;
    box-shadow: var(--shadow);
    border: 1px solid var(--border-color);
    padding: 1.5rem 1.2rem 1.2rem 1.2rem;
    margin-bottom: 2rem;
    transition: box-shadow 0.18s, transform 0.18s;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.claim-card:hover {
    box-shadow: 0 8px 32px rgba(54,99,136,0.13), 0 2px 8px rgba(0,0,0,0.06);
    transform: translateY(-4px) scale(1.01);
}

.claim-card h3 {
    color: var(--primary-color);
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 0.7rem;
    letter-spacing: 0.5px;
}

.claim-card img {
    max-width: 120px;
    max-height: 120px;
    border-radius: 8px;
    margin-bottom: 0.7rem;
    box-shadow: 0 2px 8px rgba(54,99,136,0.08);
    background: #f4f7fb;
    object-fit: contain;
}

.claim-card p {
    margin: 0.2rem 0;
    font-size: 1rem;
    color: var(--text-color);
}

.claim-status {
    margin-top: 0.7rem;
    font-size: 1.08rem;
    font-weight: 600;
    padding: 7px 0 7px 0;
    border-radius: 6px;
    display: inline-block;
    min-width: 120px;
    text-align: center;
}

.status-approved {
    color: var(--success-color);
    background: #eafaf1;
    border: 1px solid #b6e2c6;
}

.status-rejected {
    color: var(--danger-color);
    background: #fff0f0;
    border: 1px solid #f5bcbc;
}

.status-pending {
    color: var(--pending-color);
    background: #fff7e6;
    border: 1px solid #ffe0b2;
}

.claim-note {
    background: #fff7e6;
    padding: 12px 14px;
    margin-top: 1rem;
    border-left: 5px solid var(--pending-color);
    border-radius: 6px;
    color: #b26a00;
    font-size: 0.98rem;
}

a {
    color: var(--primary-color);
    text-decoration: underline;
    font-weight: 500;
}

a:hover {
    color: var(--accent-color);
}

@media (max-width: 600px) {
    .claims-container {
        padding: 0 0.5rem;
    }
    .claim-card {
        padding: 1rem 0.7rem 0.8rem 0.7rem;
    }
    h2 {
        font-size: 1.3rem;
    }
}
    </style>
</head>
<body>

    <header>
        <div class="logo">MKU Lost and Found</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="<?php echo isset($_SESSION['user_id']) ? 'userdashboard.php' : 'login.php'; ?>">Dashboard</a>
            <a href="my_claims.php">My Claims</a>
        </nav>

        <button class="mobile-menu-btn" style="display:none;background:none;border:none;font-size:1.5rem;color:var(--primary-color);cursor:pointer;">
    <i class="fas fa-bars"></i>
       </button>


        <a href="logout.php" class="login-btn">Log Out</a>
    </header>

    <div class="admin-header">
        <h2>My Claims</h2>
    </div>

    <!-- Filter Dropdown 
    <div class="filter-form">
        <form method="GET" action="my_claims.php">
            <label for="status">Filter by status:</label>
            <select name="status" onchange="this.form.submit()">
                <option value="all" <?= $filter == 'all' ? 'selected' : '' ?>>All</option>
                <option value="Pending" <?= $filter == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Approved" <?= $filter == 'Approved' ? 'selected' : '' ?>>Approved</option>
                <option value="Rejected" <?= $filter == 'Rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>
        </form>
    </div> -->

    <div class="claims-container" style="max-width: 800px; margin: auto;">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="claim-card">
                    <h3><?= htmlspecialchars($row['item_name']) ?></h3>
                    <img src="<?= htmlspecialchars($row['item_photo']) ?>" alt="Item Photo" style="max-width:120px; border-radius:5px;">
                    <p><strong>Description:</strong> <?= htmlspecialchars($row['description']) ?></p>
                    <p><strong>Place Lost:</strong> <?= htmlspecialchars($row['place_lost']) ?></p>
                    <p><strong>Your Message:</strong> <?= nl2br(htmlspecialchars($row['claim_message'])) ?></p>

                    <?php if (!empty($row['proof_photo'])): ?>
                        <p><strong>Proof Photo:</strong> <a href="<?= htmlspecialchars($row['proof_photo']) ?>" target="_blank">View</a></p>
                    <?php endif; ?>

                    <p class="claim-status 
                        <?= $row['status'] === 'Approved' ? 'status-approved' : ($row['status'] === 'Rejected' ? 'status-rejected' : 'status-pending') ?>">
                        Status: <?= htmlspecialchars($row['status']) ?>
                    </p>

                    <?php if ($row['status'] === 'Rejected'): ?>
                        <div class="claim-note">
                            ❌ Your claim was rejected.<br>
                            You may visit the Lost & Found office with strong proof of ownership (ID, witness, documents).
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center;">No claims found for this status.</p>
        <?php endif; ?>
    </div>

</body>
 </html>