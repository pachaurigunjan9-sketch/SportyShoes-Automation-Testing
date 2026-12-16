<?php
header("Content-Type: application/json");

include "../db.php";

$sql = "SELECT * FROM products";

$result = mysqli_query($conn, $sql);

$products = [];

while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

echo json_encode($products);

mysqli_close($conn);
?>