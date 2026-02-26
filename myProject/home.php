<?php
session_start();
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];



?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My E-Commerce Site</title>
    <link rel="stylesheet" href="homestyles.css">
    <style>
        /*I can compress the vector image like this. And don't use <img>
        I cannot get it to work like that*/
        svg {
        width: 400px;   
        height: 50px;  
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <svg viewBox="0 0 350 100" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="50" cy="50" r="40" fill="#FFA500" />
                <path d="M150 40 C140 10, 190 10, 180 40 Z" fill="#ffffff" stroke="#000" stroke-width="2"/>
                <text x="60" y="50" font-family="Verdana" font-size="24" fill="#FF6347">Hunter's</text>
                <text x="60" y="80" font-family="Verdana" font-size="20" fill="#32CD32">Cooking</text>
                <text x="150" y="80" font-family="Verdana" font-size="20" fill="#1E90FF">Shop</text>
            </svg>
        </div>
        <nav>
            <ul>
                <li><a href="home.html">Featured Products</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="contactUs.html">Contact Us</a></li>
                <li><a href="order.php">Cart (<span id="cartCounter">0</span>)</a></li>
                <li><a href="account.html">Hello, <?php echo $username;?>!</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="featuredProducts">
            <h2>Featured Products</h2>
            <div class="productList">
                <div class="product">
                    <h3>Whet Stone</h3>
                    <img src="Images/whetstone1.jpg">
                    <p>Whetstone Knife Sharpening Wet Stone Dual Sided 1000/6000 
                        Grit with Non-Slip 1 Pc, Bamboo Base, Black & Grey</p>
                    <p>Price: $17</p>
                    <form action="#" method="post">
                        <input type="hidden" name="product_id" value="1">
                        <button type="button">Add to Cart</button>
                    </form>
                </div>
                <div class="product">
                    <h3>Dutch Oven</h3>
                    <img src="Images/dutch_oven1.jpg">
                    <p>Lodge 6 Quart Enameled Cast Iron Dutch Oven with Lid – Dual Handles – 
                        Oven Safe up to 500° F or on Stovetop - Use to Marinate, Cook, Bake, 
                        Refrigerate and Serve – Island Spice Red</p>
                    <p>Price: $99</p>
                    <form action="#" method="post">
                        <input type="hidden" name="product_id" value="2">
                        <button type="button">Add to Cart</button>
                    </form>
                </div>
                <div class="product">
                    <h3>Spatula</h3>
                    <img src="Images/Spatula1.jpg">
                    <p>KitchenAid Classic Solid Turner, Black, 13.5x 3.3 Inch</p>
                    <p>Price: $7</p>
                    <form action="#" method="post">
                        <input type="hidden" name="product_id" value="3">
                        <button type="button">Add to Cart</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; Hunter's Store!</p>
        <p>
            <a href="#">Conact Us</a> |
            <a href="#">Hunter's Store Facebook Page</a>
        </p>
    </footer>
<!-- <script>
    cartSpanElt = document.getElementById("cartCounter")
    productButtons = document.querySelectorAll(".product button")

    productButtons.forEach(button => {
        button.addEventListener('click', () => {
            addNum(cartSpanElt)

        })
    })

    function addNum(elt) {
        num = parseInt(cartSpanElt.textContent)
        num += 1
        elt.textContent = num
    }



</script> -->
</body>
</html>