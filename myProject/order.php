<?php
session_start();
$conn = new mysqli("localhost", "root", "", "proj_db");

if (!isset($_SESSION['user_id'])) {
    echo "You must log in first.";
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$username = $_SESSION['username'];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = (int)$_POST['order_id'];
    $cart_id = (int)$_POST['cart_id'];


    $conn->query("
        UPDATE orders
        SET status = 'completed'
        WHERE order_id = $order_id
    ");

    $conn->query("
        UPDATE carts
        SET status = 'ordered'
        WHERE cart_id = $cart_id
    ");

    header("Location: contactUs.html");
    exit();

}




//get the cart
$carts_result = $conn->query("
    SELECT
        *
    FROM
        carts
    WHERE
        user_id = $user_id AND status = 'active'
");
if (!$carts_result) { //if the query failed and the user doesnt have an active cart
    echo "<h2> Database error </h2>";
    exit();
}

else if ($carts_result->num_rows === 0) {
    echo "<h2> You don't have a cart! Go back to the shop and add some items. </h2>";
    exit();
}

else { //meaning the cart result has to have more than zero rows. Hopefully just one or my database is cooked.
    $cart = $carts_result->fetch_assoc();
    $cart_id = (int)$cart['cart_id']; //make variables the same datatype as the sql column


    $conn->query("
        INSERT INTO orders (user_id, status)
        VALUES ($user_id, 'pending')
    ");
    $order_id = $conn->insert_id;

}

if (!$cart_id) {
    echo "<h2> cart id error </h2>";
    exit();
}

$cart_items_result = $conn->query("
    SELECT
        *
    FROM
        cart_items
    WHERE
        cart_id = $cart_id
");


$total = 0;

while ($cart_items_row = $cart_items_result->fetch_assoc()) {
    $item_id = (int)$cart_items_row['item_id'];
    $quantity = (int)$cart_items_row['quantity'];
    
    $conn->query("
        UPDATE items
        SET stock = stock - $quantity
        WHERE item_id = $item_id
    ");

    $items_query_result = $conn->query("
        SELECT 
            * 
        FROM
            items
        WHERE
            item_id = $item_id
    ");
    $items_result = $items_query_result->fetch_assoc();

    $item_id = (int)$items_result['item_id'];
    $stock = (int)$items_result['stock'];
    $name = $items_result['name'];
    
    
    if ($stock < 0){
        $need_more = -$stock;

        echo "<h2> $name item will cause your order to be delayed as we need to deliver
        because we need to order $need_more quantity more of stock.";
    }

    $price = (int)$items_result['price'];

    $total = $total + ($price * $quantity);

    $conn->query("
        INSERT INTO order_items (order_id, item_id, quantity, price_at_sale)
        VALUES ($order_id, $item_id, $quantity, $price)
    ");

}

$conn->query("
    UPDATE orders
    SET total = $total
    WHERE order_id = $order_id
");






?>









<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop - Kitchen Items</title>
    <link rel="stylesheet" href="homestyles.css">
    <style>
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

    <form action='order.php' method='Post'>
        <?php   
            echo "<p>Your Order will be \${$total}.";
        
            echo "<input type=hidden name='order_id' value='$order_id'>";
            echo "<input type=hidden name='cart_id' value='$cart_id'>";
        ?>
        <button type=submit>Click to place order</button>

    </form>

</body>
</html>