<!DOCTYPE html>
<html>
<head>
    <title>Validation Result</title>
    <style>
        body {
            font-family: Arial;
            background: #eef3ff;
            padding: 30px;
        }
        .box {
            width: 500px;
            background: white;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 12px rgba(0,0,0,0.3);
        }
        h2 { color: #003366; }
        p { font-size: 18px; }
        .error { color: red; font-weight: bold; }
        .success { color: green; font-weight: bold; }
    </style>
</head>
<body>

<div class="box">
<h2>Validation Results</h2>

<?php

$name    = $_POST["name"];
$city    = $_POST["city"];
$pincode = $_POST["pincode"];
$phone   = $_POST["phone"];
$email   = $_POST["email"];

$errors = [];

// Name required
if (empty($name)) {
    $errors[] = "Name is a mandatory field.";
}

// City required
if (empty($city)) {
    $errors[] = "City cannot be empty.";
}

// Pin code: exactly 6 digits
if (!preg_match("/^[0-9]{6}$/", $pincode)) {
    $errors[] = "Pin code must be exactly 6 digits.";
}

// Phone: 10 digits
if (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Phone number must be 10 digits.";
}

// Email validation
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format.";
}

// Display errors
if (!empty($errors)) {
    echo "<p class='error'>Please correct the following errors:</p>";
    echo "<ul>";
    foreach ($errors as $e) {
        echo "<li class='error'>" . $e . "</li>";
    }
    echo "</ul>";
}

// No errors → Print success + details
else {
    echo "<p class='success'>All fields are valid!</p>";
    echo "<h3>Customer Details</h3>";

    echo "<p><b>Name:</b> $name</p>";
    echo "<p><b>City:</b> $city</p>";
    echo "<p><b>Pin Code:</b> $pincode</p>";
    echo "<p><b>Phone:</b> $phone</p>";
    echo "<p><b>Email:</b> $email</p>";
}

?>

</div>
</body>
</html>
