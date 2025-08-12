<?php 
session_start();
require 'database.php';

// ✅ Include PHPMailer
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ✅ Your Gmail SMTP credentials (MUST use App Password)
$SMTP_HOST = 'smtp.gmail.com';
$SMTP_USER = 'mugishasammy03@gmail.com'; // ✅ your real Gmail address
$SMTP_PASS = 'givwixthrqeynoyy'; // ✅ Gmail App Password
$SMTP_PORT = 587;

// ✅ Function to send email
function sendClaimEmail($toEmail, $toName, $itemName, $status, $note) {
    global $SMTP_HOST, $SMTP_USER, $SMTP_PASS, $SMTP_PORT;

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = $SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = $SMTP_USER;
        $mail->Password   = $SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $SMTP_PORT;

        // ✅ This must match your Gmail account to pass SPF/DKIM
        $mail->setFrom($SMTP_USER, 'MKU Lost & Found'); // Must match Username
        $mail->addReplyTo('support@lostandfound.mku.ac.ke', 'Support Team');
        $mail->addAddress($toEmail, $toName);

        $mail->isHTML(true);
        $mail->Subject = "Your Claim for \"$itemName\" has been $status";
        $mail->Body = "
            <p>Dear <strong>$toName</strong>,</p>
            <p>Your claim for the item <strong>\"$itemName\"</strong> has been <strong>$status</strong>.</p>
            <p><strong>Admin Note:</strong><br>$note</p>
            <p>Thank you for using the MKU Lost & Found system.</p>
        ";
        $mail->AltBody = "Dear $toName,\n\nYour claim for \"$itemName\" has been $status.\n\nAdmin Note:\n$note\n\nThank you for using the MKU Lost & Found system.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        // echo "Mailer Error: " . $mail->ErrorInfo;
        return false;
    }
}

// ✅ Approve or Reject logic
if (isset($_POST['action']) && isset($_POST['id'])) {
    $action = $_POST['action'] === 'approve' ? 'Approved' : 'Rejected';
    $claim_id = intval($_POST['id']);
    $admin_note = trim($_POST['admin_note']);

    // Get email, name, item
    $stmt = $conn->prepare("SELECT ci.item_id, u.email, u.username, fi.item_name 
                            FROM claim_items ci 
                            JOIN user u ON ci.user_id = u.id 
                            JOIN found_items fi ON ci.item_id = fi.id 
                            WHERE ci.id = ?");
    $stmt->bind_param("i", $claim_id);
    $stmt->execute();
    $stmt->bind_result($item_id, $user_email, $username, $item_name);
    $stmt->fetch();
    $stmt->close();

    // ✅ Check if another claim on this item is already approved
    $stmt2 = $conn->prepare("SELECT u.username, u.email, u.phone 
                             FROM claim_items ci 
                             JOIN user u ON ci.user_id = u.id 
                             WHERE ci.item_id = ? AND ci.status = 'Approved' LIMIT 1");
    $stmt2->bind_param("i", $item_id);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    $first_claimer = $result2->fetch_assoc();
    $stmt2->close();

    // ✅ Update claim status
    $stmt3 = $conn->prepare("UPDATE claim_items SET status = ?, admin_note = ? WHERE id = ?");
    $stmt3->bind_param("ssi", $action, $admin_note, $claim_id);
    $stmt3->execute();
    $stmt3->close();

    // ✅ Email to user
    if ($action === 'Approved' && $first_claimer) {
        // This is a second claim being approved, include info about first claimer
        $admin_note .= "\n\nNote: This item was already claimed. Please contact the first claimer:\n"
                     . "Name: " . $first_claimer['username'] . "\n"
                     . "Email: " . $first_claimer['email'] . "\n"
                     . "Phone: " . $first_claimer['phone'];
    }

    sendClaimEmail($user_email, $username, $item_name, $action, $admin_note);
}

// ✅ Fetch all pending claims for admin review
$sql = "SELECT ci.id AS claim_id, ci.item_id, ci.status, ci.claim_message, ci.place_lost, ci.student_id_number, ci.proof_photo,
               ci.share_info_consent, ci.witness_name, ci.witness_contact, ci.witness_message,
               fi.item_name, fi.description, fi.photo, u.username, u.email
        FROM claim_items ci
        JOIN found_items fi ON ci.item_id = fi.id
        JOIN user u ON ci.user_id = u.id
        WHERE ci.status = 'Pending'
        ORDER BY ci.created_at DESC";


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
    flex-direction: column;
    gap: 0.7rem;
    margin-top: 1.2rem;
}

.item-actions textarea {
    width: 100%;
    min-height: 60px;
    border: 1px solid #dbeafe;
    border-radius: 6px;
    padding: 0.7rem 1rem;
    font-size: 1rem;
    background: #f8fafc;
    margin-bottom: 0.5rem;
    transition: border-color 0.2s, box-shadow 0.2s;
    resize: vertical;
}

.item-actions textarea:focus {
    border-color: var(--primary-color);
    outline: none;
    box-shadow: 0 0 0 2px #cfe2f3;
}

.action-btn {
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

@media (max-width: 900px) {
    .admin-header {
        padding: 1.2rem 0.5rem 1rem 0.5rem;
    }
    .items-container {
        padding: 0 0.5rem;
    }
    .items-grid {
        gap: 1rem;
    }
}

@media (max-width: 600px) {
    header {
        flex-direction: column;
        align-items: flex-start;
        padding: 0.7rem 3%;
    }
    .nav-menu {
        flex-direction: column;
        gap: 1rem;
        width: 100%;
        display: none;
        background: var(--white);
        position: absolute;
        top: 60px;
        left: 0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        padding: 1rem 0;
    }
    .nav-menu.active {
        display: flex;
    }
    .mobile-menu-btn {
        display: block;
        margin-left: auto;
    }
    .header-buttons {
        width: 100%;
        justify-content: flex-end;
    }
    .items-grid {
        grid-template-columns: 1fr;
    }
    .item-card {
        max-width: 98vw;
        margin: 0 auto;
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
    <h2><i class="fas fa-user-shield"></i> Admin Panel - Review Claims</h2>
</div>

<div class="items-container">
    <?php if ($result->num_rows > 0): ?>
        <div class="items-grid">
            <?php while($row = $result->fetch_assoc()): ?>


                <?php 
                // Check if another approved claim already exists for this item
                                $claim_id = $row['claim_id'];
            $item_id = $row['item_id'];

            $check_stmt = $conn->prepare("SELECT id FROM claim_items WHERE item_id = ? AND status = 'Approved' AND id != ?");
            $check_stmt->bind_param("ii", $item_id, $claim_id);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            $is_second_claim = $check_result->num_rows > 0;
            $check_stmt->close();
                 ?>

                <div class="item-card">
                    <img src="<?= htmlspecialchars($row['photo']) ?>" class="item-image" alt="Item Photo">

                    <div class="item-details">
                        <h3 class="item-name"><?= htmlspecialchars($row['item_name']) ?></h3>

                        <p class="item-info"><i class="fas fa-user"></i> Claimer: <?= htmlspecialchars($row['username']) ?></p>
                        <p class="item-info"><i class="fas fa-comment"></i> <?= htmlspecialchars($row['claim_message']) ?></p>
                        <p class="item-info"><i class="fas fa-map-pin"></i> Lost At: <?= htmlspecialchars($row['place_lost']) ?></p>
                        <p class="item-info"><i class="fas fa-id-card"></i> Student ID: <?= htmlspecialchars($row['student_id_number']) ?>
                    </p>

                    <?php if ($is_second_claim): ?>
                        <div class="item-info" style="background: #fff3cd; border: 1px solid #ffeeba; padding: 10px; border-radius: 5px; margin-top: 10px;">
                            <strong>⚠️ Note:</strong> This is a second claim on an item that has already been approved.<br>
                            You may want to verify details of the first claimer before proceeding.<br>
                            If approved, the second claimer will receive info about the first claimer (if allowed).
                        </div>
                    <?php endif; ?>

                                                <!-- Show info sharing consent -->
                            <p class="item-info"><strong>Allow Info Sharing:</strong> 
                                <?= $row['share_info_consent'] ? '✅ Yes' : '❌ No' ?>
                            </p>

                            <!-- Show witness details if available -->
                            <?php if (!empty($row['witness_name'])): ?>
                                <div class="item-info" style="background:#f2f2f2; padding:10px; border-radius:5px; margin-top:10px;">
                                    <strong>👤 Witness Name:</strong> <?= htmlspecialchars($row['witness_name']) ?><br>
                                    <strong>📞 Contact:</strong> <?= htmlspecialchars($row['witness_contact']) ?><br>
                                    <strong>📝 Message:</strong> <?= nl2br(htmlspecialchars($row['witness_message'])) ?>
                                </div>
                            <?php endif; ?>
                            
                        
                        <?php if (!empty($row['proof_photo'])): ?>
                            <p class="item-info"><i class="fas fa-image"></i> 
                                <a href="<?= htmlspecialchars($row['proof_photo']) ?>" target="_blank">View Proof</a>
                            </p>
                        <?php endif; ?>

                        <p class="item-info"><strong>Status:</strong> <?= htmlspecialchars($row['status']) ?></p>

                          <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" class="item-actions">
                        <!-- Hidden input to send claim ID -->
                        <input type="hidden" name="id" value="<?= htmlspecialchars($row['claim_id']) ?>">

                        <!-- Admin Note Textarea -->
                        <textarea name="admin_note" placeholder="Enter admin note..." 
                                  style="width: 100%; margin-bottom: 10px; padding: 8px; border: 1px solid #ccc; border-radius: 5px;">
                            <?= htmlspecialchars($row['admin_note'] ?? '') ?>
                        </textarea>

                        <!-- Approve Button -->
                        <button type="submit" name="action" value="approve" class="action-btn approve-btn">
                            <i class="fas fa-check"></i> Approve
                        </button>

                        <!-- Reject Button with Confirmation -->
                        <button type="submit" name="action" value="reject" class="action-btn reject-btn" 
                                onclick="return confirm('Are you sure you want to reject this claim?');">
                            <i class="fas fa-times"></i> Reject
                        </button>
                    </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="no-items">
            <i class="fas fa-inbox"></i>
            <h3>No Claims Yet</h3>
            <p>All good! No one has claimed an item yet.</p>
        </div>
    <?php endif; ?>
</div>

</body>
<script type="text/javascript">
    
    document.querySelectorAll('.item-actions').forEach(form => {
    form.addEventListener('submit', function(e) {
        const action = e.submitter.value; // 'approve' or 'reject'
        let message = action === 'approve'
            ? 'Are you sure you want to approve this claim?'
            : 'Are you sure you want to reject this claim?';

        if (!confirm(message)) {
            e.preventDefault(); // Cancel form submission
        } else {
            // Wait a moment then redirect
            setTimeout(() => {
                window.location.href = 'admin.php';
            }, 500); // Redirect after 0.5 sec
        }
    });
});
</script>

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