<html>
    <!--
    Author: Noah McCarthy
    Course: CSD-440
    Assignment: Module 9.2
    Date: December 5, 2026
    Purpose: Populate a database table on database baseball_01
-->
<head>
    <title>Populate Beyblade X Database</title>
    <link rel="stylesheet" href="Noahstyle.css">
</head>
<body>
<div class="center">
<?php

$conn = mysqli_connect("localhost", "student1", "pass", "baseball_01"); // host, user, pass, database
if(!$conn){
    die("Connection failed");
}

$sql = "INSERT INTO beyblades_X (beyName, beyModel, beyRatchet, beyBit, beySpin, beyType, beyWeight)
        VALUES
        ('Dran Sword', 'BX-01', '3-60', 'Flat', 'RightSpin', 'Attack', 34.5),
        ('Dran Sword', 'BX-07', '3-60', 'Flat', 'RightSpin', 'Attack', 34.5),
        ('Shark Edge', 'BX-14', '3-60', 'Low Flat', 'RightSpin', 'Attack', 35.0),
        ('Lightning L-Drago Rapid Hit', 'BX-00', '1-60', 'Flat', 'LeftSpin', 'Attack', 33.4),
        ('Pheonix Wing', 'BX-00', '9-80', 'Disc Ball', 'RightSpin', 'Stamina', 39.1),
        ('Rhino Horn', 'BX-19', '3-80', 'Spike', 'RightSpin', 'Defense', 33.0),
        ('Wizard Arrow', 'BX-14 06', '3-60', 'Taper', 'RightSpin', 'Balance', 32.0)";

if(mysqli_query($conn, $sql)) {?>
    <h1>Table Populated</h1>
<?php } else { ?>
    <h1>Table Empty</h1>
<?php }

mysqli_close($conn);

?>
<br><br>
<a href="NoahIndex.php">Go to home</a></li>
</div>
</body>
</html>