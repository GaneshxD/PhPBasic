<!DOCTYPE html>
<html>
<head>
    <title>Task 11: Array Search</title>
</head>
<body>
    <?php
    $users = [
        ["email" => "ram@gmail.com"],
        ["email" => "sita@gmail.com"],
        ["email" => "hari@gmail.com"]
    ];

    $newEmail = "ram@gmail.com"; 
    
    echo "<p>Checking email: $newEmail</p>";

    $exists = false;
    foreach ($users as $user) {
        if ($user['email'] === $newEmail) {
            $exists = true;
            break;
        }
    }

    if ($exists) {
        echo "<p>Email already exists</p>";
    } else {
        echo "<p>Email available</p>";
    }
    ?>
</body>
</html>