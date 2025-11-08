<?php
include('connection.php');

echo "<h1>Project Structure Overview</h1>";

// Show all PHP files
echo "<h2>PHP Files in Project:</h2>";
$files = glob("*.php");
foreach ($files as $file) {
    echo "<p>• $file</p>";
}

// Show database tables
echo "<h2>Database Tables:</h2>";
$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_array()) {
    echo "<p><strong>Table: " . $row[0] . "</strong></p>";
    
    // Show table structure
    $desc = $conn->query("DESCRIBE " . $row[0]);
    while ($col = $desc->fetch_assoc()) {
        echo "<span style='margin-left: 20px;'>• " . $col['Field'] . " (" . $col['Type'] . ")</span><br>";
    }
}
?>