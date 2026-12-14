<?php
/*
    Author: Noah McCarthy
    Course: CSD-440
    Assignment: Module 10.2
    Date: December 13, 2026
    Purpose: Encode user input to JSON
*/
// Retrieve form information
$name = $_POST['Name'];
$occupation = $_POST['Occupation'];
$birthday = $_POST['Birthday'];
$number = (int)$_POST['Number'];
$color = $_POST['Color'];
$activity = $_POST['Activity'];
$heightFeet = (int)$_POST['HeightFeet'];
$heightInches = (int)$_POST['HeightInches'];
$weight = (float)$_POST['Weight'];
// Turn the infromation into an array for JSON
$userInfo = array(
    "Name" => $name,
    "Occupation" => $occupation,
    "Birthday" => $birthday,
    "FavoriteNumber" => $number,
    "FavoriteColor" => $color,
    "PreferredActivity" => $activity,
    "Height" => array(
        "Feet" => $heightFeet,
        "Inches" => $heightInches,
    ),
    "Weight" => $weight
);
// Convert array to JSON
$jsonData = json_encode($userInfo, JSON_PRETTY_PRINT);
// Check if Json converted if not return error otherwise print JSON
header('Content-Type: application/json');
if ($jsonData === false) {
    echo "Error encoding JSON: " . json_last_error_msg();
} else {
    echo $jsonData;
}
?>