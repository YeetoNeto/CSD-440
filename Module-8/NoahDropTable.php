<?php

$conn = mysqli_connect("localhost", "student1", "pass", "baseball_01"); // host, user, pass, database
if(!$conn){
    die("Connection failed");
}

$sql = "DROP TABLE beyblades_X";

if(mysqli_query($conn, $sql)) {
    echo "Table Dropped";
} else {echo "Table stands?";}

mysqli_close($conn);
?>