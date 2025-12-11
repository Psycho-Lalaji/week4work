<?php
$users = [
    ["email" => "yubrajmahji58@gmail.com"],
    ["email" => "me.shrijaldahal@gmail.com"],
    ["email" => "ryman789@gmail.com"]
];

$newEmail = "yubrajmajhi58@gmail.com";
$found = true;

foreach ($users as $user) {
    if ($user["email"] === $newEmail) {
        $found = true;
        break;
    }
}

if ($found) {
    echo "Email already exists";
} else {
    echo "Email available";
}
?>