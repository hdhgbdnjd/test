<?php
// Get all products or filter by category
function getProducts($category = null) {
    global $conn;
    $sql = "SELECT * FROM products";
    if ($category && $category != 'all') {
        $category = $conn->real_escape_string($category);
        $sql .= " WHERE category = '$category'";
    }
    $sql .= " ORDER BY id DESC";
    
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get Best Sellers
function getBestSellers($limit = 3) {
    global $conn;
    $sql = "SELECT * FROM products WHERE is_best_seller = 1 LIMIT $limit";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Add New Product
function addProduct($name, $price, $old_price, $stock, $category, $description = "", $image = "") {
    global $conn;
    $name = $conn->real_escape_string($name);
    $price = (float)$price;
    $old_price = (float)$old_price; // Manual old price
    $stock = (int)$stock;
    $category = $conn->real_escape_string($category);
    $description = $conn->real_escape_string($description);
    $image = $conn->real_escape_string($image);
    
    // Default Icon based on category (Fallback)
    $icon = 'fas fa-box';
    if($category == 'windows') $icon = 'fab fa-windows';
    if($category == 'office') $icon = 'fab fa-microsoft';
    if($category == 'security') $icon = 'fas fa-shield-alt';

    if(empty($image)) {
         $image = 'assets/img/default.png'; 
    }

    $sql = "INSERT INTO products (name, description, price, old_price, category, stock, image_icon, image) 
            VALUES ('$name', '$description', $price, $old_price, '$category', $stock, '$icon', '$image')";
    
    return $conn->query($sql);
}

// Update Product
function updateProduct($id, $name, $price, $old_price, $stock, $category, $description, $image = null) {
    global $conn;
    $id = (int)$id;
    $name = $conn->real_escape_string($name);
    $price = (float)$price;
    $old_price = (float)$old_price;
    $stock = (int)$stock;
    $category = $conn->real_escape_string($category);
    $description = $conn->real_escape_string($description);
    
    $imageSQL = "";
    if ($image !== null && !empty($image)) {
        $image = $conn->real_escape_string($image);
        $imageSQL = ", image = '$image'";
    }

    $sql = "UPDATE products SET 
            name = '$name', 
            price = $price, 
            old_price = $old_price, 
            stock = $stock, 
            category = '$category', 
            description = '$description' 
            $imageSQL
            WHERE id = $id";
            
    return $conn->query($sql);
}

// Get Single Product
function getProduct($id) {
    global $conn;
    $id = (int)$id;
    $result = $conn->query("SELECT * FROM products WHERE id = $id");
    return $result->fetch_assoc();
}

// Delete Product
function deleteProduct($id) {
    global $conn;
    $id = (int)$id;
    return $conn->query("DELETE FROM products WHERE id = $id");
}

// Get Stats
function getStats() {
    global $conn;
    $stats = [];
    
    // Total Sales (Mock for now, or sum from orders)
    $res = $conn->query("SELECT SUM(amount) as total FROM orders");
    $stats['sales'] = $res->fetch_assoc()['total'] ?? 0;
    
    // New Orders
    $res = $conn->query("SELECT COUNT(*) as count FROM orders");
    $stats['orders'] = $res->fetch_assoc()['count'] ?? 0;
    
    // Low Stock
    $res = $conn->query("SELECT COUNT(*) as count FROM products WHERE stock < 5");
    $stats['low_stock'] = $res->fetch_assoc()['count'] ?? 0;
    
    return $stats;
}
?>
