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
            padding: 15px;
            box-shadow: 0 2px 5px// rgba(0, 0, 0, 0.2);
            position: fixed;
            width: 100%;
            top:0;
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

        .gallery-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .gallery-item {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .gallery-item:hover {
            transform: scale(1.03);
        }

        .gallery-item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .gallery-item .caption {
            padding: 10px;
            text-align: center;
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 15px 0;
            
            width: 100%;
            bottom: 0;
        }
        button{
            color:green;
            background-color:white;
            
        }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photo Gallery - Fast Food</title>
</head>
<body>
        <br><br>
    <h2>Welcome to the Fast Food Photo Gallery</h2>
    <p>Explore our delicious range of fast food items!</p>
        <form action="photo_process.php"method="post">
    <div class="gallery-container">
        <div class="gallery-item">
            <img src="Img1.jpg" alt="Burger">
            <div class="caption">Classic Cheesy Burger</div>
            <div class="caption"><button>₹25</button></div>
            
        </div>
        <div class="gallery-item">
            <img src="Img2.jpg" alt="Pizza">
            <div class="caption">Wood-Fired Margherita Pizza</div>
            <div class="caption"><button>₹30</button></div>
        </div>
        <div class="gallery-item">
            <img src="Img3.jpg" alt="Fries">
            <div class="caption">Crispy French Fries</div>
            <div class="caption"><button>₹35</button></div>
        </div>
        <div class="gallery-item">
            <img src="Img4.jpg" alt="Sandwich">
            <div class="caption">Grilled Veggie Sandwich</div>
            <div class="caption"><button>₹40</button></div>
        </div>
        <div class="gallery-item">
            <img src="Img5.jpg" alt="Wrap">
            <div class="caption">Spicy Chicken Wrap</div>
            <div class="caption"><button>₹50</button></div>
        </div>
        <div class="gallery-item">
            <img src="Img6.jpg" alt="Ice Cream">
            <div class="caption">Vanilla Ice Cream</div>
            <div class="caption"><button>₹45</button></div>
        </div>
        <div class="gallery-item">
            <img src="Img7.jpeg" alt="Taco">
            <div class="caption">Crunchy Veg Taco</div>
            <div class="caption"><button>₹55</button></div>
        </div>
        <div class="gallery-item">
            <img src="Img8.jpeg" alt="Shake">
            <div class="caption">Oreo Milkshake</div>
            <div class="caption"><button>₹60</button></div>
        </div>
    </div>
    </form>
</body>
</html>
<?php include 'footer.php'; ?>
