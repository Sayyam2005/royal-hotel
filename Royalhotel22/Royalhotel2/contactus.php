<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <link rel="stylesheet" href="contactus.css">
</head>
<body>
    
    <div class="container">
        
        <div class="info-section">
            <h2>Talk</h2>
            <p> +91 091160 14964</p>

            <h2>Meet</h2>
            <p>Village-Hawala, Badi Hawala Rd,
                <br>Udaipur, Bari, <br>Rajasthan, IN (313025)</p>

            <h2>Connect</h2>
            <p>Udaipur@royalhotels.com</p>
        </div>

        <div class="form-section">
            <form action="#" method="POST">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" name="phone" required>

                <label for="location">Select Location:</label>
                <select id="location" name="location">
                    <option value="">--Please choose Location--</option>
                    <option value="sonamarg">Udaipur</option>
                    <option value="srinagar">Jaipurr</option>
                    <option value="leh">jaisalmer</option>
                </select>

                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject" required>

                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="5" required></textarea>

                <button type="submit">Submit</button>
            </form>
        </div>
    </div>
</body>
</html>
