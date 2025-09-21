<?php
$servername = "localhost";
$username = "root";  // Default username in XAMPP
$password = "";  // Default password is empty in XAMPP
$dbname = "hotel_booking";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['destination']);
    $country_code = $_POST['countryCode'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $aadhar = $_POST['aadhar'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $persons = $_POST['Person'];
    $rooms = $_POST['Room'];

    $sql = "INSERT INTO bookings (name, country_code, phone, email, aadhar, checkin, checkout, persons, rooms)
            VALUES ('$name', '$country_code', '$phone', '$email', '$aadhar', '$checkin', '$checkout', '$persons', '$rooms')";

    if ($conn->query($sql) === TRUE) {
        echo "<h2>Booking Successful!</h2>";
        echo "<p><strong>Name:</strong> $name</p>";
        echo "<p><strong>Phone:</strong> $country_code $phone</p>";
        echo "<p><strong>Email:</strong> $email</p>";
        echo "<p><strong>Aadhar:</strong> $aadhar</p>";
        echo "<p><strong>Check-in:</strong> $checkin</p>";
        echo "<p><strong>Check-out:</strong> $checkout</p>";
        echo "<p><strong>Persons:</strong> $persons</p>";
        echo "<p><strong>Rooms:</strong> $rooms</p>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="process-booking.css"/>
</head>
<body>
    
</body>
</html>
