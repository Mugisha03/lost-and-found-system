<?php 
require 'database.php';
require 'fpdf.php';

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Title
$pdf->Cell(190, 10, 'MKU Lost and Found - Admin Report', 0, 1, 'C');
$pdf->Ln(10);

// Stats Section
$pdf->SetFont('Arial', '', 12);

$stats = [
    'Total Found Items' => $conn->query("SELECT COUNT(*) AS total FROM found_items")->fetch_assoc()['total'],
    'Total Claims' => $conn->query("SELECT COUNT(*) AS total FROM claim_items")->fetch_assoc()['total'],
    'Pending Claims' => $conn->query("SELECT COUNT(*) AS total FROM claim_items WHERE status = 'Pending'")->fetch_assoc()['total'],
    'Approved Claims' => $conn->query("SELECT COUNT(*) AS total FROM claim_items WHERE status = 'Approved'")->fetch_assoc()['total'],
    'Rejected Claims' => $conn->query("SELECT COUNT(*) AS total FROM claim_items WHERE status = 'Rejected'")->fetch_assoc()['total'],
    'Returned Items' => $conn->query("SELECT COUNT(*) AS total FROM claim_items WHERE returned_status = 'Returned'")->fetch_assoc()['total']
];

foreach ($stats as $label => $value) {
    $pdf->Cell(95, 10, $label . ':', 0, 0);
    $pdf->Cell(95, 10, $value, 0, 1);
}
$pdf->Ln(8);

// Table Header
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(54, 99, 136);
$pdf->SetTextColor(255);
$pdf->Cell(10, 10, '#', 1, 0, 'C', true);
$pdf->Cell(45, 10, 'Claimer', 1, 0, 'C', true);
$pdf->Cell(55, 10, 'Item Name', 1, 0, 'C', true);
$pdf->Cell(35, 10, 'Status', 1, 0, 'C', true);
$pdf->Cell(45, 10, 'Date Claimed', 1, 1, 'C', true);

// Table Body
$pdf->SetFont('Arial', '', 11);
$pdf->SetTextColor(0);

$query = "SELECT ci.created_at, ci.status, u.username, fi.item_name 
          FROM claim_items ci
          JOIN user u ON ci.user_id = u.id
          JOIN found_items fi ON ci.item_id = fi.id
          ORDER BY ci.created_at DESC";
$result = $conn->query($query);

$counter = 1;
while ($row = $result->fetch_assoc()) {
    $pdf->Cell(10, 10, $counter++, 1);
    $pdf->Cell(45, 10, $row['username'], 1);
    $pdf->Cell(55, 10, $row['item_name'], 1);
    $pdf->Cell(35, 10, $row['status'], 1);
    $pdf->Cell(45, 10, date('d M Y, H:i', strtotime($row['created_at'])), 1);
    $pdf->Ln();
}

$pdf->Output('D', 'MKU_Admin_Report.pdf');
 ?>