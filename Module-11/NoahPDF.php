<?php
/* 
Assignment 11.2 by Noah McCarthy
Date: 12/16/2026
Purpose: use php fpdf to create a pdf file using a database from module 8
*/
require('fpdf19/fpdf.php');

$conn = new mysqli("localhost", "student1", "pass", "baseball_01");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Create PDF w/ Header
$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Beyblade X', 0, 0, 'C');
$pdf->Ln(10);

// Table headers
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(100, 10, 'beyName', 1);
$pdf->Cell(30, 10, 'beyModel', 1);
$pdf->Cell(30, 10, 'beyRatchet', 1);
$pdf->Cell(30, 10, 'beyBit', 1);
$pdf->Cell(30, 10, 'beySpin', 1);
$pdf->Cell(30, 10, 'beyType', 1);
$pdf->Cell(30, 10, 'beyWeight', 1);
$pdf->Ln();
// Insert data into table
$sql = "SELECT * FROM beyblades_X";
$result = $conn->query($sql);
$pdf->SetFont('Arial', '', 11);
while ($row = $result->fetch_assoc()) {

    $pdf->Cell(100, 10, $row['beyName'], 1);
    $pdf->Cell(30, 10, $row['beyModel'], 1);
    $pdf->Cell(30, 10, $row['beyRatchet'], 1);
    $pdf->Cell(30, 10, $row['beyBit'], 1);
    $pdf->Cell(30, 10, $row['beySpin'], 1);
    $pdf->Cell(30, 10, $row['beyType'], 1);
    $pdf->Cell(30, 10, $row['beyWeight'], 1);
    $pdf->Ln();
}
//Footer
$pdf->Ln(10);
$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(0, 10, 'Beyblade X Database Report', 0, 0, 'C');

$pdf->Output('D', 'Beyblade.pdf');

$conn->close();
?>