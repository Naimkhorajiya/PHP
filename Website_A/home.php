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
        }

        header {
            background-color: #333;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
                color: white;
            text-align: center;
            position: fixed;
            width: 100%;
            top: 0%;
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

        .food-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin: 40px auto;
            max-width: 1000px;
            gap: 30px;
        }

        .food-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 250px;
            text-align: center;
            padding: 20px;
            transition: transform 0.3s;
        }

        .food-card:hover {
            transform: scale(1.05);
        }

        .food-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }

        .food-card h3 {
            margin-top: 15px;
            font-size: 20px;
            color: #333;
        }

        .food-card p {
            font-size: 14px;
            color: #666;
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
    <title>Fast Food Home Page</title>
</head>
<body>
    <br><br><br><br>
    <h2>Welcome to Fast Food Heaven!</h2>

    <div class="food-container">
        <div class="food-card">
            <img src="H_Img1.jpg" alt="Burger">
            <h3>Cheesy Burger</h3>
            <p>cheese & tomato</p>
        </div>
        <div class="food-card">
            <img src="H_Img2.jpg" alt="Pizza">
            <h3>Margherita Pizza</h3>
            <p>Classic Italian pizza with fresh basil.</p>
        </div>
        <div class="food-card">
            <img src="H_Img3.jpg" alt="Fries">
            <h3>French Fries</h3>
            <p>golden fries served with ketchup.</p>
        </div>
        <div class="food-card">
            <img src="H_Img4.webp" alt="Sandwich">
            <h3>Grilled Sandwich</h3>
            <p>Perfectly toasted sandwich with fresh veggies & sauce.</p>
        </div>
        <div class="food-card">
            <img src="H_Img5.jpeg" alt="Hot Dog">
            <h3>Classic Hot Dog</h3>
            <p>Juicy sausage with mustard and ketchup.</p>
        </div>
        <div class="food-card">
            <img src="H_Img6.jpeg" alt="Red sauce pasta">
            <h3>Red sauce pasta</h3>
            <p>Spicy Italian Pasta with tomato sauce, garlic and chilli flakes.</p>
        </div>
    </div>
    
</body>
</html>
<?php include 'footer.php'; ?>
