<?php 
require 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['claim_id'])) {
    $claim_id = intval($_POST['claim_id']);

    $stmt = $conn->prepare("UPDATE claim_items SET returned_status = 'Returned' WHERE id = ?");
    $stmt->bind_param("i", $claim_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: approved_claimed_items.php");
exit;

 ?>