<!DOCTYPE html>
<html>
<head>
    <title>Manual Email Format Check</title>
    <style>
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h2>Enter your email:</h2>
    <form method="post">
        <input type="text" name="email" required>
        <input type="submit" value="Check Email">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = trim($_POST["email"]);
        $atPos = strpos($email, "@");
        $dotPos = strpos($email, ".");

        if ($atPos !== false && $dotPos !== false && $atPos > 0) {
            echo "<p class='success'>Email format looks good!</p>";
        } else {
            echo "<p class='error'>Email format incorrect (basic check).</p>";
        }
    }
    ?>
</body>
</html>