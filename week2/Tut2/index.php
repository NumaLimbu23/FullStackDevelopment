<?php
// Exercise 14: Load the external function library
require_once 'functions.php';
?>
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
    // Exercise 1
    echo "<h2>Exercise 1: Indexed Array (Categories)</h2>";
    $categories = ["Laptops", "Phones", "Accessories", "Audio"];
    echo "<ul>";
    foreach ($categories as $category) {
        echo "<li>$category</li>";
    }
    echo "</ul>";

    // Exercise 2
    echo "<h2>Exercise 2: Associative Array (Single Product)</h2>";
    $product = [
        "name" => "Wireless Mouse",
        "price" => 850,
        "stock" => 12
    ];
    echo "<p><strong>Product:</strong> " . $product["name"] . " | ";
    echo "<strong>Price:</strong> " . formatPrice($product["price"]) . " | ";
    echo "<strong>Stock:</strong> " . $product["stock"] . "</p>";

    // Exercise 3
    $products = [
        ["id" => 101, "name" => "Wireless Mouse", "category" => "Accessories", "price" => 850, "stock" => 12],
        ["id" => 102, "name" => "USB-C Cable", "category" => "Accessories", "price" => 350, "stock" => 25],
        ["id" => 103, "name" => "Mechanical Keyboard", "category" => "Accessories", "price" => 4500, "stock" => 8],
        ["id" => 104, "name" => "Bluetooth Earbuds", "category" => "Audio", "price" => 2200, "stock" => 0],
        ["id" => 105, "name" => "Laptop Stand", "category" => "Accessories", "price" => 950, "stock" => 5]
    ];

    // Exercise 4
    echo "<h2>Exercise 3 & 4: Product Catalogue</h2>";
    echo "<ul>";
    foreach ($products as $item) {
        echo "<li>{$item['name']} ({$item['category']}) - " . formatPrice($item['price']) . " | Stock: {$item['stock']}</li>";
    }
    echo "</ul>";

    // Exercise 5: Price greater than 500
    echo "<h2>Exercise 5: Products Priced Over Rs. 500</h2>";
    $expensiveProducts = array_filter($products, function($item) {
        return $item["price"] > 500;
    });
    echo "<ul>";
    foreach ($expensiveProducts as $item) {
        echo "<li>{$item['name']} - " . formatPrice($item['price']) . "</li>";
    }
    echo "</ul>";

    // Exercise 6: Stock below 10
    echo "<h2>Exercise 6: Low Stock Products (Below 10)</h2>";
    $lowStockProducts = array_filter($products, function($item) {
        return $item["stock"] < 10;
    });
    echo "<ul>";
    foreach ($lowStockProducts as $item) {
        echo "<li>{$item['name']} - Stock remaining: {$item['stock']}</li>";
    }
    echo "</ul>";

    // Exercise 7: Array of product names only
    echo "<h2>Exercise 7: Product Names Only (array_map)</h2>";
    $productNames = array_map(function($item) {
        return $item["name"];
    }, $products);
    echo "<ul>";
    foreach ($productNames as $name) {
        echo "<li>$name</li>";
    }
    echo "</ul>";

    // Exercise 8: Array of formatted display strings
    echo "<h2>Exercise 8: Formatted Display Strings (array_map)</h2>";
    $displayStrings = array_map(function($item) {
        return $item["name"] . " - " . formatPrice($item["price"]);
    }, $products);
    echo "<ul>";
    foreach ($displayStrings as $str) {
        echo "<li>$str</li>";
    }
    echo "</ul>";

    // Exercise 9: Total value of all stock (price * stock)
    echo "<h2>Exercise 9: Total Inventory Value (array_reduce)</h2>";
    $totalStockValue = array_reduce($products, function($carry, $item) {
        return $carry + ($item["price"] * $item["stock"]);
    }, 0);
    echo "<p><strong>Total Value of All Stock:</strong> " . formatPrice($totalStockValue) . "</p>";

    // Exercise 10: Count products with stock > 0
    echo "<h2>Exercise 10: In-Stock Product Count (array_reduce)</h2>";
    $inStockCount = array_reduce($products, function($count, $item) {
        return $item["stock"] > 0 ? $count + 1 : $count;
    }, 0);
    echo "<p><strong>Products currently in stock:</strong> $inStockCount out of " . count($products) . "</p>";

    // Exercise 11: Reversed copy of the catalogue
    echo "<h2>Exercise 11: Reversed Product Catalogue (array_reverse)</h2>";
    $reversedProducts = array_reverse($products);
    echo "<ul>";
    foreach ($reversedProducts as $item) {
        echo "<li>[ID: {$item['id']}] {$item['name']} - " . formatPrice($item['price']) . "</li>";
    }
    echo "</ul>";

    // Exercise 12, 13 & 14: Calling getProductsUnderPrice() & formatPrice() from functions.php
    echo "<h2>Exercise 12, 13 & 14: Products Under Rs. 1,000</h2>";
    $affordableProducts = getProductsUnderPrice($products, 1000);
    echo "<ul>";
    foreach ($affordableProducts as $item) {
        echo "<li>{$item['name']} - " . formatPrice($item['price']) . " (Stock: {$item['stock']})</li>";
    }
    echo "</ul>";
    ?>
</body>
</html>