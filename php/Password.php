<!DOCTYPE html>
<html>
<head>
    <title>Password Rule Validator</title>
    <style>
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h2>Enter a password:</h2>
    <form method="post">
        <input type="password" name="password" required>
        <input type="submit" value="Validate">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $password = $_POST["password"];
        $errors = [];

        if (strlen($password) < 8) {
            $errors[] = "Password must be at least 8 characters.";
        }

        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = "Password must include at least one number.";
        }

        if (!preg_match('/[\W_]/', $password)) {
            $errors[] = "Password must include at least one special character.";
        }

        if (empty($errors)) {
            echo "<p class='success'>Password is valid!</p>";
        } else {
            foreach ($errors as $error) {
                echo "<p class='error'>$error</p>";
            }
        }
    }
    ?>
</body>
</html>