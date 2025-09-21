<?php
// Database Connection
$servername = "localhost";
$username = "root"; // Default XAMPP username
$password = ""; // Default XAMPP password is empty
$dbname = "presibook";

// Create Connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['destination'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $aadhar = $_POST['aadhar'];
    $room_type = $_POST['room_type']; // Should be room_type instead of countryCode
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $persons = $_POST['Person'];
    $rooms = $_POST['Room'];

    $sql = "INSERT INTO bookings (name, phone, email, aadhar, room_type, checkin_date, checkout_date, persons, rooms) 
            VALUES ('$name', '$phone', '$email', '$aadhar', '$room_type', '$checkin', '$checkout', '$persons', '$rooms')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Booking Successful!'); window.location.href='presidentialbook.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url("photos\form images.jpg"); /* Background image for body */
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 150vh;
            margin: 0;
        }
        .booking-form {
            background-image: url("photos\form images.jpg"); /* Background image for form */
            background-size: cover;
            padding: 20px;
            border-radius: 20px; /* Slightly rounded corners */
            width: 500px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            opacity: 0.9; /* Transparency effect */
        }
        .booking-form h2 {
            text-align: center;
            color: white;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
            color: white;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
            background-color: #fff;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            margin-top: 15px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .form-container {
            background-color: rgba(0, 0, 0, 0.5); /* Dark overlay for better readability */
            padding: 40px;
            border-radius: 15px;
        }
    </style>
</head>
<body>
    
    <div class="booking-form">
        <h2>Book Your Room</h2>
        <form action="" method="POST">
            <label for="destination">Your Name:</label>
            <input type="text" id="destination" name="destination" placeholder="Enter Your Name" required>

            <label for="phone">Phone Number:</label>
            <div>
                <select id="countryCode" name="countryCode">
                    <option value="+1">🇺🇸 +1 (USA)</option>
                    <option value="+44">🇬🇧 +44 (UK)</option>
                    <option value="+91" selected>🇮🇳 +91 (India)</option>
                    <option value="+61">🇦🇺 +61 (Australia)</option>
                    <option value="+81">🇯🇵 +81 (Japan)</option>
                </select>
                <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" maxlength="10" minlength="10" placeholder="Enter Your Mobile number" required>
            </div>

            <label for="email">E Mail:</label>
            <input type="email" id="email" name="email" placeholder="abc@gmail.com" required>

            <label for="aadhar">Aadhar Card Number:</label>
            <input type="text" id="aadhar" name="aadhar" pattern="[0-9]{12}" maxlength="12" minlength="12" placeholder="0000 0000 0000" required>

            <label for="room_type">Room Type:</label>
            <select id="room_type" name="room_type">
                <option value="Presidential Suite Room">Presidential Suite Room</option>
                <option value="Presidential Terrace Suite">Presidential Terrace Suite</option>
            </select>

            <label for="check-in">Check-in Date:</label>
            <input type="date" id="check-in" name="checkin" required>

            <label for="check-out">Check-out Date:</label>
            <input type="date" id="check-out" name="checkout" required>

            <label for="Person">Number of Persons:</label>
            <select id="Person" name="Person">
                <option value="1">1 Person</option>
                <option value="2">2 Persons</option>
                <option value="3">3 Persons</option>
                <option value="4">4 Persons</option>
            </select>

            <label for="Room">Number of Rooms:</label>
            <select id="Room" name="Room">
                <option value="1">1 Room</option>
                <option value="2">2 Rooms</option>
                <option value="3">3 Rooms</option>
                <option value="4">4 Rooms</option>
            </select>
            <button id="payButton"><a href=aa.php>Pay Now</a></button>
            <button type="submit">Submit</button>
        </form>
    </div>

</body>
</html>
