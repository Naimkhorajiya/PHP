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

        .about-container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
            line-height: 1.7;
            font-size: 18px;
            color: #555;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .about-container h3 {
            color: #333;
            margin-top: 20px;
        }

        .about-container p {
            margin-bottom: 15px;
        }
        
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 15px 0; 
            width: 100%;
            bottom: 0;
        }


    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Fast Food</title>
</head>
<body>

    <h2>Welcome to Our Fast Food World!</h2>

    <div class="about-container">
        <h3>Who We Are</h3>
        <p>Established in 2020, FastBite is your go-to destination for mouth-watering fast food made with fresh, high-quality ingredients. We are passionate about serving delicious food that brings people together.</p>
        <p>At Rajkot, we're passionate about serving delicious, affordable meals made fast — without compromising on quality. Since our doors first opened in 2020, we've been committed to delivering bold flavors, friendly service, and a welcoming experience for every customer.</p>
        <h3>Our Mission</h3>
        <p>To deliver the best fast food experience with exceptional taste, speedy service, and friendly smiles. We aim to be the favorite local hangout for families, students, and food lovers.</p>

        <h3>What We Serve</h3>
        <p>From cheesy burgers, crispy fries, loaded sandwiches, spicy wraps to wood-fired pizzas we have it all! Every bite is crafted with care to satisfy your cravings.</p>

        <h3>Why Choose Us?</h3>
        <ul>
            <li>✅ 100% Fresh Ingredients</li>
            <li>✅ Quick Service & Hygiene</li>
            <li>✅ Affordable Prices</li>
            <li>✅ Friendly Atmosphere</li>
        </ul>

        <h3>Visit Us Today</h3>
        <p>We are located in the heart of your city with branches across the region. Whether dine-in, takeaway, or home delivery we are here to serve you better, faster, tastier!</p>
    </div>

</body>
</html>
<?php include 'footer.php'; ?>
