<?php

// Exercise 9:
function formatPrice($price) {
    return "Rs. " . $price;
}

// Exercise 10: 
function getProductsUnderPrice($products, $maxPrice) {
    $result = [];
    foreach ($products as $product) {
        if ($product["price"] <= $maxPrice) {
            $result[] = $product;
        }
    }
    return $result;
}

?>