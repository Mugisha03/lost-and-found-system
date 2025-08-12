<?php 
session_start();
require 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $user_id = $_SESSION['user_id'];
    $item_id = intval($_POST['item_id']);
    $claim_message = trim($_POST['claim_message']);
    $place_lost = trim($_POST['place_lost']);
    $student_id_number = trim($_POST['student_id_number']);

    // Optional proof photo upload
    $proof_photo = null;
    if (isset($_FILES['proof_photo']) && $_FILES['proof_photo']['error'] == 0) {
        $upload_dir = "image/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $filename = basename($_FILES['proof_photo']['name']);
        $target_path = $upload_dir . uniqid() . "_" . $filename;

        if (move_uploaded_file($_FILES['proof_photo']['tmp_name'], $target_path)) {
            $proof_photo = $target_path;
        } else {
            echo "<p>❌ Failed to upload proof photo.</p>";
        }
    }
            $share_info_consent = isset($_POST['share_info_consent']) ? 1 : 0;

        $witness_name = trim($_POST['witness_name']);
        $witness_contact = trim($_POST['witness_contact']);
        $witness_message = trim($_POST['witness_message']);

        // ✅ Corrected this line (added $ before stmt)
        $stmt = $conn->prepare("INSERT INTO claim_items 
            (user_id, item_id, claim_message, place_lost, student_id_number, proof_photo, share_info_consent, witness_name, witness_contact, witness_message)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("iissssisss", $user_id, $item_id, $claim_message, $place_lost, $student_id_number, $proof_photo, $share_info_consent, $witness_name, $witness_contact, $witness_message);
        

    if ($stmt->execute()) {
        header("Location: userdashboard.php?claim_success=1");
        exit();
    } else {
        echo "<p>❌ Failed to submit claim: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}
 ?>