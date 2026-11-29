<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 2 - Advanced PHP</title>
</head>
<body>
    <h1>Week 2 - Advanced PHP</h1>
    <p>Full Stack Web Development - Week 2 Tutorial</p>

    <?php
        // Exercise 11:
        require_once "functions.php";

        // Exercise 1: 
        $categories = ["Laptops", "Phones", "Accessories", "Audio"];

        echo "<h2>Exercise 1: Categories</h2>";
        echo "<ul>";
        foreach ($categories as $category) {
            echo "<li>$category</li>";
        }
        echo "</ul>";

        // Exercise 2: 
        $product = [
            "name" => "Wireless Mouse",
            "price" => 850,
            "stock" => 12
        ];

        echo "<h2>Exercise 2: One Product</h2>";
        echo "<p>Name: " . $product["name"] . "</p>";
        echo "<p>Price: " . $product["price"] . "</p>";
        echo "<p>Stock: " . $product["stock"] . "</p>";

        // Exercise 3: 
        $products = [
            ["id"=>101, "name"=>"Wireless Mouse",     "category"=>"Accessories", "price"=>850,   "stock"=>12],
            ["id"=>102, "name"=>"USB-C Cable",        "category"=>"Accessories", "price"=>350,   "stock"=>25],
            ["id"=>103, "name"=>"Gaming Laptop",      "category"=>"Laptops",     "price"=>95000, "stock"=>5],
            ["id"=>104, "name"=>"Smartphone",         "category"=>"Phones",      "price"=>32000, "stock"=>8],
            ["id"=>105, "name"=>"Bluetooth Speaker",  "category"=>"Audio",       "price"=>2500,  "stock"=>15],
            ["id"=>106, "name"=>"Headphones",         "category"=>"Audio",       "price"=>1800,  "stock"=>10]
        ];

        echo "<h2>Exercise 3: Product Catalogue</h2>";
        echo "<ul>";
        foreach ($products as $p) {
            echo "<li>" . $p["name"] . " | " . $p["category"] . " | " . formatPrice($p["price"]) . " | Stock: " . $p["stock"] . "</li>";
        }
        echo "</ul>";

        // Exercise 4: array_filter (price > 500)
        $expensive = array_filter($products, function($p) {
            return $p["price"] > 500;
        });

        echo "<h2>Exercise 4: Products over Rs. 500</h2>";
        echo "<ul>";
        foreach ($expensive as $p) {
            echo "<li>" . $p["name"] . " - " . formatPrice($p["price"]) . "</li>";
        }
        echo "</ul>";

        // Exercise 5: array_map (only names) 
        $names = array_map(function($p) {
            return $p["name"];
        }, $products);

        echo "<h2>Exercise 5: Product Names</h2>";
        echo "<ul>";
        foreach ($names as $name) {
            echo "<li>$name</li>";
        }
        echo "</ul>";

        // Exercise 6:
        $totalValue = array_reduce($products, function($total, $p) {
            return $total + ($p["price"] * $p["stock"]);
        }, 0);

        echo "<h2>Exercise 6: Total Stock Value</h2>";
        echo "<p>Total: " . formatPrice($totalValue) . "</p>";

        // Exercise 8: array_reverse
        $reversed = array_reverse($products);

        echo "<h2>Exercise 8: Reversed Catalogue</h2>";
        echo "<ul>";
        foreach ($reversed as $p) {
            echo "<li>" . $p["id"] . " - " . $p["name"] . "</li>";
        }
        echo "</ul>";

        echo "<p>Original first product: " . $products[0]["name"] . "</p>";
        echo "<p>Reversed first product: " . $reversed[0]["name"] . "</p>";

        // Exercise 10: 
        $cheap = getProductsUnderPrice($products, 1000);

        echo "<h2>Exercise 10: Products at or under Rs. 1000</h2>";
        echo "<ul>";
        foreach ($cheap as $p) {
            echo "<li>" . $p["name"] . " - " . formatPrice($p["price"]) . "</li>";
        }
        echo "</ul>";
    ?>
</body>
</html>