<?php
$jsonData = file_get_contents('Product.json');


$product = json_decode($jsonData, true);


foreach ($product as $product) {
    echo "Product: " . $product['name'] . "<br>";
    echo "Price: Rs. " . $product['price'] . "<br><br>";
}
?>