<!DOCTYPE html>

<html>

<head>
    <title>Sporty Shoes</title>
    
    <link rel="stylesheet" href="css/style.css">
 
</head>
<body>
     
    <h1>Welcome to Sporty Shoes</h1>
     <nav>
    <a href="index.php">Home</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="cart.php">My Cart</a>
    <a href="order_history.php">Order History</a>
    <a href="login.php">Login</a>
</nav>
     
      <p>Cart Items: <span id="cartCount">0</span></p>

    <img src="images/shoes1.jpg" alt="Running Shoes" width="300">
   
   <h2>
    <a href="product.php">Running Shoes</a>
</h2>
    <p>Price: ₹1999</p>
     <form action="add_to_cart.php" method="POST">
     <button type="submit" id="addToCart">Add To Cart</button>
</form>
   
    <p id="cartProduct">Your cart is empty.</p>
    <p id="cartQuantity"></p>
    <p id="cartPrice"></p>

    
   <script> 
        document.getElementById("addToCart").onclick = function() {
            let count = document.getElementById("cartCount");
            count.innerText = Number(count.innerText) + 1;
            document.getElementById("cartQuantity").innerText = "Quantity: " + count.innerText; 
            document.getElementById("cartProduct").innerText = "Running Shoes";
            document.getElementById("cartPrice").innerText = "Price:  ₹1999";         
             alert("Product added to cart successfully!");
             };
            
    </script>
      


</body>
</html>