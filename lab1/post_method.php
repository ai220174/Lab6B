<!DOCTYPE html>
<html>
<head>
    <title>PHP POST Method</title>
</head>
<body>

<?php
if (isset($_POST["name"])) {
    echo "<p>Hi, " . $_POST["name"] . "</p>";
}
?>

<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    Name: <input type="text" name="name">
    <input type="submit" value="Submit">
</form>

</body>
</html>
