<html>
    <!--
    Author: Noah McCarthy
    Course: CSD-440
    Assignment: Module 9.2
    Date: December 5, 2026
    Purpose: Drop a database table on database baseball_01
-->
<head>
    <title>Delete Beyblade X Database</title>
    <link rel="stylesheet" href="Noahstyle.css">
</head>
<body>
<div class="center">
<?php

$conn = mysqli_connect("localhost", "student1", "pass", "baseball_01"); // host, user, pass, database
if(!$conn){
    die("Connection failed");
}

$sql = "DROP TABLE beyblades_X";

if(mysqli_query($conn, $sql)) { ?>
    <h1>Table Dropped</h1>
<?php } else { ?>
    <h1>Table stands</h1>
<?php }

mysqli_close($conn);
?>
<br><br>
<a href="NoahIndex.php">Go to home</a></li>
</div>
</body>
</html>