<!DOCTYPE html>
<html>
<head>
    <title>User Info Preview</title>
</head>
<body>
    <h2>Fill in your details:</h2>
    <form method="post">
        Name: <input type="text" name="name" required><br><br>
        Age: <input type="number" name="age" min="1" required><br><br>
        Favorite Programming Language:
        <select name="language" required>
            <option value="">--Select--</option>
            <option value="Python">AIR MARSAL</option>
            <option value="JavaScript">CABINCREW</option>
            <option value="PHP">TICKETING OFFICER</option>
            <option value="Java">FLIFHT DISPATCHER</option>
            <option value="JavaScript">Passenger Ground Service(PSG)</option>
        </select><br><br>
        <input type="submit" value="Preview Info">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = trim($_POST["name"]);
        $age = $_POST["age"];
        $language = $_POST["language"];

        if ($name && $age && $language) {
            echo "<h3>User Info Preview:</h3>";
            echo "<p>Hello <strong>$name</strong>, Aged <strong>$age</strong>, Who loves <strong>$language</strong>!</p>";
        } else {
            echo "<p style='color:red;'>Please fill out all fields correctly.</p>";
        }
    }
    ?>
</body>
</html>