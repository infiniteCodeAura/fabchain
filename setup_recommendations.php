<?php
// setup_recommendations.php
include('connection.php');

echo "Setting up recommendation system tables...<br>";

// Create order_items table
$sql = "CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT,
    product_name VARCHAR(255),
    product_id INT,
    customer_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "✅ order_items table created successfully<br>";
} else {
    echo "❌ Error creating table: " . $conn->error . "<br>";
}

// Insert sample data
$sampleData = [
    [1, 'Silk', 1], [1, 'Dhaka', 1], [1, 'Cotton', 1],
    [2, 'Wool', 2], [2, 'Pashmina', 2], [2, 'Silk', 2],
    [3, 'Silk', 3], [3, 'Dhaka', 3], [3, 'Linen', 3],
    [4, 'Cotton', 4], [4, 'Hemp', 4],
    [5, 'Silk', 5], [5, 'Dhaka', 5], [5, 'Wool', 5],
    [6, 'Wool', 1], [6, 'Pashmina', 1],
    [7, 'Linen', 2], [7, 'Cotton', 2],
    [8, 'Silk', 3], [8, 'Pashmina', 3],
    [9, 'Dhaka', 4], [9, 'Cotton', 4],
    [10, 'Wool', 5], [10, 'Linen', 5]
];

$inserted = 0;
foreach ($sampleData as $data) {
    $order_id = $data[0];
    $product_name = $data[1];
    $customer_id = $data[2];
    
    $sql = "INSERT INTO order_items (order_id, product_name, customer_id) 
            VALUES ('$order_id', '$product_name', '$customer_id')";
    
    if ($conn->query($sql) === TRUE) {
        $inserted++;
    }
}

echo "✅ $inserted sample records inserted successfully<br>";
echo "🎉 Recommendation system setup complete!<br>";

// Test if it works
echo "<br><strong>Testing recommendation engine:</strong><br>";
include('recommendation_engine.php');
$engine = new RecommendationEngine($conn);
$recommendations = $engine->getProductRecommendations("Silk");

foreach ($recommendations as $product => $confidence) {
    echo "• $product: $confidence% match<br>";
}
?>