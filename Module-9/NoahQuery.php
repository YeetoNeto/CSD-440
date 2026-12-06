<!DOCTYPE html>
<html>
    <!--
    Author: Noah McCarthy
    Course: CSD-440
    Assignment: Module 9.2
    Date: December 5, 2026
    Purpose: Use user input to search a database table on database baseball_01
-->
<head>
<title>Beyblade X Query Result</title>
<link rel="stylesheet" href="Noahstyle.css">
</head>
<?php
$conn = mysqli_connect("localhost", "student1", "pass", "baseball_01");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// Get user input
$beyName = $_POST['beyName'];
// Prepare SQL statement
$sql = "SELECT * FROM beyblades_X WHERE beyName LIKE ?";
$stmt = mysqli_prepare($conn, $sql);
$search = "%" . $beyName . "%";
mysqli_stmt_bind_param($stmt, "s", $search);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if (!$result) {
    die("Query Failed");
}
?>

<body>
<div class="center">
<?php
if (mysqli_num_rows($result) > 0) {
?>
<h1> Beyblade X Database </h1>
<table>
    <tr>
        <th>ID</th>
        <th>Bey Name</th>
        <th>Bey Model</th>
        <th>Bey Ratchet</th>
        <th>Bey Bit</th>
        <th>Bey Spin</th>
        <th>Bey Type</th>
        <th>Bey Weight</th>
    </tr>
<?php
// Display records
while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
    <td> <?php echo htmlspecialchars($row['beyID']); ?></td>
    <td> <?php echo htmlspecialchars($row['beyName']); ?></td>
    <td> <?php echo htmlspecialchars($row['beyModel']); ?></td>
    <td> <?php echo htmlspecialchars($row['beyRatchet']); ?></td>
    <td> <?php echo htmlspecialchars($row['beyBit']); ?></td>
    <td> <?php echo htmlspecialchars($row['beySpin']); ?></td>
    <td> <?php echo htmlspecialchars($row['beyType']); ?></td>
    <td> <?php echo htmlspecialchars($row['beyWeight']); ?></td>
    </tr>
<?php } ?>
    </table>
    <br><br>
    <a href="NoahQuery.html">Go back</a></li>
<?php
} else { ?>
    <h1>No matching Beyblades found.</h1>
    <br><br>
    <a href="NoahQuery.html">Go back</a></li>
<?php } 
// Close connection
mysqli_free_result($result);
mysqli_close($conn);
?>
</div>
</body>

</html>