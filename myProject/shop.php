<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$conn = new mysqli("localhost", "root", "", "proj_db");
if($conn->connect_error) {
    die("Connect failed: " . $conn->connect_error);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'], $_POST['quantity'])) {
    
    $item_id = (int)$_POST['item_id'];      
    $quantity = (int)$_POST['quantity']; 


    $carts_result = $conn->query("
        SELECT
            *
        FROM
            carts
        WHERE
            user_id = $user_id AND status='active'
        LIMIT
            1
    ");

    //even if no rows matches a query, $carts_result will still be an object. 
    //so to check if a row was returned you say num_rows>0.
    if ($carts_result->num_rows>0) {
        $carts_row = $carts_result->fetch_assoc(); //fetch_assoc() makes an associative array
        $cart_id = $carts_row['cart_id'];
    }

    else {
        $conn->query("
            INSERT INTO carts (user_id)
            VALUES ($user_id)
        ");

        //I just found out about a cool trick!
        //insert_id is a property of the connection that stores the ID 
        //of the last row you inserted using an AUTO_INCREMENT column.
        //You DON'T need to do a whole other query! (Like I've been doing...)

        $cart_id = $conn->insert_id;
    }

    //I'm going to do the cart_items queries and logic after the carts checking so I just have to 
    //write it once. And also avoid confusing code. 

    $cart_items_result = $conn->query("
        SELECT
            *
        FROM
            cart_items
        WHERE
            cart_id = $cart_id AND item_id = $item_id
        LIMIT
            1
    ");

    if ($cart_items_result->num_rows > 0) {
        $conn->query("
            UPDATE
                cart_items
            SET
                quantity
            =
                quantity + $quantity
            WHERE
                cart_id = $cart_id AND item_id = $item_id
        ");
    }
    else {
        $conn->query("
            INSERT INTO cart_items (cart_id, item_id, quantity)
            VALUES ($cart_id, $item_id, $quantity)
        ");
    }


    $items_result = $conn->query("
        SELECT name FROM items WHERE item_id = $item_id LIMIT 1
    ");
    $row = $items_result->fetch_assoc();
    $item_name = $row['name'];
    $item_added_message = "$item_name added to your cart!";
}

//we will populate the html with this. Kind of like we did in assignments.
$items_result = $conn->query("SELECT * FROM items ORDER BY created_at DESC");

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop - Kitchen Items</title>
    <link rel="stylesheet" href="homestyles.css">
    <style>
        .product {
            border: 1px solid #ccc;
            padding: 16px;
            margin: 12px;
            width: 250px;
            display: inline-block;
            vertical-align: top;
        }
        .product h3 { margin: 0 0 8px 0; }
        .product p { margin: 4px 0; }
        .product form { margin-top: 8px; }

        svg {
        width: 1000px;   
        height: 200px;  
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
                <li><a href="home.php">Featured Products</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="contactUs.html">Contact Us</a></li>
                <li><a href="order.php">Cart</a></li>
                <li><a href="account.html">Hello, <?php echo $username;?>!</a></li>
            </ul>
        </nav>
    </header>

    <h1>Kitchen Shop</h1>

    <?php if (isset($message)) echo "<p>$item_added_message</p>"; ?>

    <?php while ($item = $items_result->fetch_assoc()): ?>
        <div class="product">
            <h3><?php echo htmlspecialchars($item['name']); ?></h3>

            <p><?php echo htmlspecialchars($item['description']); ?></p>

            <p>Price: $<?php echo number_format($item['price'], 2); ?></p>

            <form method="POST">
                <input type="hidden" name="item_id" value="<?php echo $item['item_id']; ?>">

                <label>Qty:
                    <input type="number" name="quantity" value="1" min="1">
                </label>

                <button type="submit">Add to Cart</button>
            </form>
        </div>
    <?php endwhile; ?>

</body>
</html>