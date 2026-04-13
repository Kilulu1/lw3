<?php

declare(strict_types=1);
function filterByPriceRange(array $products, float $min, float $max): array {
    return array_filter($products, function ($product) use ($min, $max) {
        return isset($product['price']) &&
               is_numeric($product['price']) &&
               $product['price'] >= $min && $product['price'] <= $max;});
}
$products = [
    ['name' => 'Товар 1', 'price' => 990.50],
    ['name' => 'Товар 2', 'price' => 1500.00],
    ['name' => 'Товар 3', 'price' => 2500.00],
    ['name' => 'Товар 4', 'price' => 499.99],
];

$filtered = filterByPriceRange($products, 1000, 2000);

print_r($filtered);