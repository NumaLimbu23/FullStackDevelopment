<?php

// Exercise 12: Format a price into a string like "Rs. 850"
function formatPrice($price) {
    return "Rs. " . number_format($price);
}

// Exercise 13: Filter products at or below a maximum price
function getProductsUnderPrice($products, $maxPrice) {
    return array_filter($products, function($product) use ($maxPrice) {
        return $product["price"] <= $maxPrice;
    });
}