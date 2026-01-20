<?php
require_once "../includes/auth_member.php";
require_once "../includes/db.php";
require_once "../includes/fpdf.php";

$stmt = $pdo->prepare("
    SELECT id, name, father_name, mobile, profile_photo
    FROM members
    WHERE id = ?
");
$stmt->execute([$_SESSION['member_id']]);
$m = $stmt->fetch(PDO::FETCH_ASSOC);

$pdf = new FPDF('L', 'mm', [85, 54]);
$pdf->AddPage();
$pdf->SetAutoPageBreak(false);

/* Background */
$pdf->SetFillColor(245, 247, 247);
$pdf->Rect(0, 0, 85, 54, 'F');

/* Title */
$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(0, 51, 102);
$pdf->Cell(0, 7, 'Krishi Gram Vikash Samiti, Latehar', 0, 1, 'C');

/* Divider */
$pdf->Line(2, 12, 83, 12);

/* Photo */
$photo = "../uploads/members/" . $m['profile_photo'];
if (!empty($m['profile_photo']) && file_exists($photo)) {
    $pdf->Image($photo, 3, 15, 18, 22);
} else {
    $pdf->Rect(3, 15, 18, 22);
    $pdf->SetFont('Arial', '', 6);
    $pdf->Text(5, 28, 'No Photo');
}

/* Member Info */
$pdf->SetXY(25, 16);
$pdf->SetFont('Arial', '', 7);
$pdf->SetTextColor(0, 0, 0);

$pdf->Cell(0, 4, 'Name: ' . $m['name'], 0, 1);
$pdf->SetX(25);
$pdf->Cell(0, 4, 'Father: ' . $m['father_name'], 0, 1);
$pdf->SetX(25);
$pdf->Cell(0, 4, 'Mobile: ' . $m['mobile'], 0, 1);
$pdf->SetX(25);
$pdf->Cell(
    0,
    4,
    'Member ID: GVS-' . str_pad($m['id'], 5, '0', STR_PAD_LEFT),
    0,
    1
);

/* Footer */
$pdf->SetY(46);
$pdf->SetFont('Arial', '', 6);
$pdf->Cell(0, 4, 'Issued on: ' . date('d M Y'), 0, 1, 'C');

$pdf->Output('I', 'membership_card.pdf');
exit;
