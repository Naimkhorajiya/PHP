<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f0f5;
            color: #333;
            padding-bottom: 100px;
        }

        header {
            background-color: #333;
            padding: 15px 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        nav {
            display: flex;
            justify-content: center;
            gap: 30px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 10px;
            transition: all 0.3s ease;
        }

        nav a:hover {
            background-color: white;
            color: #333;
            border-radius: 5px;
        }

        h2 {
            text-align: center;
            margin-top: 40px;
            font-size: 28px;
            color: #444;
        }

        p {
            text-align: center;
            font-size: 18px;
            color: #555;
        }

        .contact-container {
            max-width: 600px;
            margin: 40px auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .contact-container input[type="text"],
        .contact-container input[type="email"],
        .contact-container textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .contact-container input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #333;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .contact-container input[type="submit"]:hover {
            background-color: #555;
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 15px 0;
            /* position: fixed; */
            width: 100%;
            bottom: 0px;
        }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - FastBite</title>
</head>
<body>

    <h2>Contact FastBite</h2>
    <p>Got questions, feedback, or custom orders? We'd love to hear from you!</p>

    <div class="contact-container">
        <form action="contact_page.php" method="POST">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <textarea name="message" rows="5" placeholder="Your message (e.g. bulk order inquiry, feedback, or suggestion)" required></textarea>
            <input type="submit" value="Send Message">
        </form>
        <p style="text-align:center; margin-top: 20px;">
            📞 Phone: <strong>+91 76239 00000</strong><br>
            📍 Address: <strong>Tithava,Wankaner,Morbi,Gujarat</strong><br>
            📧 Email: <strong>website@fastbite.com</strong>
        </p>
    </div>

</body>
</html>

<?php include 'footer.php'; ?>
