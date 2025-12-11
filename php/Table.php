<!DOCTYPE html>
<html>
<head>
    <title>Multiplication Table Generator</title>
</head>
<body>
    <h2>Enter a number below:</h2>
    <form method="post">
        <input type="number" name="number" required>
        <input type="submit" value="Generate">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num = $_POST["number"];
        echo "<h3>Multiplication Table for $num:</h3>";
        echo "<ul>";
        for ($i = 1; $i <= 10; $i++) {
            $result = $num * $i;
            echo "<li>$num × $i = $result</li>";
        }
        echo "</ul>";
    }
    ?>
</body>
</html>