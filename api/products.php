<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Allow React app to fetch

require_once '../includes/config.php';

// Fetch products
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);

$products = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'description' => $row['description'],
            'price' => (float)$row['price'],
            'originalPrice' => (float)$row['old_price'],
            'rating' => 5.0, // Default or fetch if exists
            'sales' => 100, // Default
            'badge' => $row['is_best_seller'] ? 'Best Seller' : '',
            'color' => "bg-gradient-to-br from-blue-600/20 to-cyan-600/20", // Default styling
            'image' => $row['image'] ?? null,
            'image_icon' => $row['image_icon'] ?? 'fas fa-box'
        ];
    }
}

echo json_encode($products);
$conn->close();
?>
