<!DOCTYPE html>
<html lang="en">
<head>
    <title>CSD 440 - Server Side Scripting</title>
</head>
<body>
    <h1> This is a greeting</h1>
    <?php
    $user = "Noah McCarthy";
        echo "Hello, World! From, $user";
        ?>
     <br> <br>   
     <h1> This is a loop that will run 10 times </h1>
    <?php
     for ($i = 0; $i < 10; $i++) {
        echo "<br> This is loop number: $i";
    }
    ?>
    
</body>
</html>