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

if(mysqli_query($conn, $sql)) {
    echo "Table created";
} else {echo "Table failed";}

mysqli_close($conn);
?>