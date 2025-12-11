<!DOCTYPE html>
<html>
<head>
    <title>Vowel Counter</title>
</head>
<body>
    <h2>Enter a sentence:</h2>
    <form method="post">
        <input type="text" name="sentence" required>
        <input type="submit" value="Count Vowels">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $sentence = strtolower($_POST["sentence"]);
        $vowels = ['a', 'e', 'i', 'o', 'u'];
        $count = 0;

        for ($i = 0; $i < strlen($sentence); $i++) {
            if (in_array($sentence[$i], $vowels)) {
                $count++;
            }
        }

        echo "<h3>Number of vowels: $count</h3>";
    }
    ?>
</body>
</html>