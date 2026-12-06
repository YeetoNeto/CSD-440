<html>
    <!--
    Author: Noah McCarthy
    Course: CSD-440
    Assignment: Module 9.2
    Date: December 5, 2026
    Purpose: Create a database table on database baseball_01
-->
<head>
    <title>Create Beyblade X Database</title>
    <link rel="stylesheet" href="Noahstyle.css">
</head>
<body>
<div class="center">
<?php

$conn = mysqli_connect("localhost", "student1", "pass", "baseball_01"); // host, user, pass, database
if(!$conn){
    die("Connection failed");
}

$sql = "Create TABLE beyblades_X (
    beyID INT AUTO_INCREMENT PRIMARY KEY,
    beyName VARCHAR(100) NOT NULL,
    beyModel VARCHAR(100) NOT NULL,
    beyRatchet VARCHAR(100) NOT NULL,
    beyBit VARCHAR(100) NOT NULL,
    beySpin VARCHAR(100) NOT NULL,
    beyType VARCHAR(100) NOT NULL,
    beyWeight DECIMAL(3,1) NOT NULL
)";

if(mysqli_query($conn, $sql)) { ?>
    <h1>Table created</h1>
<?php } else { ?><h1>Table failed</h1><?php }

mysqli_close($conn);
?>
<br><br>
<a href="NoahIndex.php">Go to home</a></li>
</div>
</body>
</html>