<!DOCTYPE html>
<html>
<head>
    <title>Beyblade X Database</title>
    <link rel="stylesheet" href="Noahstyle.css">
</head>
<body>
    <?php
$conn = mysqli_connect("localhost", "student1", "pass", "baseball_01"); // host, user, pass, database
if(!$conn){
    die("Connection failed");
}

$sql = "SELECT * FROM beyblades_X";
$result = mysqli_query($conn, $sql);
if(!$result) {
    die("Query Failed");
} ?>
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
    <td> <?php echo htmlspecialchars($row['beyWeight']); ?>g</td>
    </tr>
<?php } 
// Close connection
mysqli_free_result($result);
mysqli_close($conn);
?>
</table>
</body>

</html>