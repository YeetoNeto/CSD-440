<html>
    <!--
    Author: Noah McCarthy
    Course: CSD-440
    Assignment: Module 9.2
    Date: December 5, 2026
    Purpose: Add user input to a database table on database baseball_01
-->
<head>
    <title>Add Beyblade Result</title>
    <link rel="stylesheet" href="Noahstyle.css">
</head>
<body>
<div class="center">
<?php

$conn = mysqli_connect("localhost", "student1", "pass", "baseball_01");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Retrieve form data
$beyName = $_POST['beyName'];
$beyModel = $_POST['beyModel'];
$beyRatchet = $_POST['beyRatchet'];
$beyBit = $_POST['beyBit'];
$beySpin = $_POST['beySpin'];
$beyType = $_POST['beyType'];
$beyWeight = $_POST['beyWeight'];

$sql = "INSERT INTO beyblades_X
        (beyName, beyModel, beyRatchet, beyBit, beySpin, beyType, beyWeight)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param(
    $stmt,
    "ssssssd",
    $beyName,
    $beyModel,
    $beyRatchet,
    $beyBit,
    $beySpin,
    $beyType,
    $beyWeight
);

if (mysqli_stmt_execute($stmt)) { ?>
    <h1>Beyblade successfully added!</h1>
<?php } else { ?>
    <h1>Error adding Beyblade!</h1>
<?php } 
mysqli_stmt_close($stmt);
mysqli_close($conn);

?>
<br><br>
<a href="NoahForm.html">Go back</a></li>
</div>
</body>
</html>