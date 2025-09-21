<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Payment</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .payment-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
        }
        .payment-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .input-group {
            margin-bottom: 15px;
        }
        .input-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .checkout-btn {
            width: 100%;
            background: #28a745;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .checkout-btn:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <h2>Hotel Payment</h2>
        <div class="input-group">
            <label>Cardholder Name</label>
            <input type="text" id="cardholder" placeholder="Enter your name">
        </div>
        <div class="input-group">
            <label>Card Number</label>
            <input type="text" id="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19">
        </div>
        <div class="input-group">
            <label>Expiration Date</label>
            <input type="text" id="expiry" placeholder="MM/YY" maxlength="5">
        </div>
        <div class="input-group">
            <label>CVV</label>
            <input type="text" id="cvv" placeholder="123" maxlength="3">
        </div>
        <button class="checkout-btn" onclick="processPayment()">Pay Now</button>
    </div>
    
    <script>
        function processPayment() {
            let cardholder = document.getElementById("cardholder").value;
            let cardNumber = document.getElementById("cardNumber").value;
            let expiry = document.getElementById("expiry").value;
            let cvv = document.getElementById("cvv").value;
            
            if (cardholder === "" || cardNumber === "" || expiry === "" || cvv === "") {
                alert("Please fill in all fields");
                return;
            }
            
            let formData = new FormData();
            formData.append("cardholder", cardholder);
            formData.append("cardNumber", cardNumber);
            formData.append("expiry", expiry);
            formData.append("cvv", cvv);
            
            fetch("", {
                method: "POST",
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert(data);
            })
            .catch(error => {
                alert("Error: " + error);
            });
        }
    </script>
    
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "payment";
    
        $conn = new mysqlid($servername, $username, $password, $dbname);
    
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
    
        $cardholder = $_POST['cardholder'];
        $cardNumber = $_POST['cardNumber'];
        $expiry = $_POST['expiry'];
        $cvv = $_POST['cvv'];
    
        $sql = "INSERT INTO payments (cardholder_name, card_number, expiry_date, cvv) 
                VALUES ('$cardholder', '$cardNumber', '$expiry', '$cvv')";
    
        if ($conn->query($sql) === TRUE) {
            echo "Payment Successful!";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    
        $conn->close();
    }
    ?>
</body>
</html>
