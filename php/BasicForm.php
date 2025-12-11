<!DOCTYPE html>
<html>
<head>
    <title>Basic Form Validation</title>
    <style>
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>
    <h2>Enter your details:</h2>
    <form method="post">
        Full Name: <input type="text" name="fullname"><br><br>
        Email: <input type="email" name="email"><br><br>
        <input type="submit" value="Submit">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = trim($_POST["fullname"]);
        $email = trim($_POST["email"]);

        if (empty($name) || empty($email)) {
            echo "<p class='error'>Please fill in all required fields.</p>";
        } else {
            echo "<p class='success'>All good!</p>";
        }
    }
    ?>
</body>
</html>