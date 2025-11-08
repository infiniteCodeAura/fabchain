<?php
include('connection.php');
include('recommendation_engine.php');

// Create recommendation engine instance WITH database connection
$engine = new RecommendationEngine($conn);

// Test with different fabrics
$fabrics = ['Silk', 'Dhaka', 'Wool', 'Cotton', 'Linen', 'Pashmina', 'Hemp'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FabChain - Recommendation Engine Test</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            color: white;
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .test-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .fabric-test {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .fabric-test:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        
        .fabric-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .fabric-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-size: 1.2rem;
        }
        
        .fabric-title {
            font-size: 1.4rem;
            color: #333;
            font-weight: 600;
        }
        
        .recommendation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            margin: 8px 0;
            border-radius: 8px;
            background: #f8f9fa;
            transition: background 0.3s ease;
        }
        
        .recommendation:hover {
            background: #e9ecef;
        }
        
        .product-name {
            font-weight: 500;
            color: #495057;
        }
        
        .confidence-score {
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
        
        .high-match {
            background: #d4edda;
            color: #155724;
        }
        
        .medium-match {
            background: #fff3cd;
            color: #856404;
        }
        
        .low-match {
            background: #f8d7da;
            color: #721c24;
        }
        
        .no-recommendations {
            text-align: center;
            color: #6c757d;
            font-style: italic;
            padding: 20px;
        }
        
        @media (max-width: 768px) {
            .test-grid {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧠 FabChain Smart Recommendations</h1>
            <p>Powered by Apriori Algorithm - Discovering fabric pairing patterns</p>
        </div>
        
        <div class="test-grid">
            <?php foreach ($fabrics as $fabric): ?>
            <div class="fabric-test">
                <div class="fabric-header">
                    <div class="fabric-icon">🧵</div>
                    <div class="fabric-title">Recommendations for <?php echo $fabric; ?></div>
                </div>
                
                <?php
                $recommendations = $engine->getProductRecommendations($fabric);
                
                if (!empty($recommendations)) {
                    foreach ($recommendations as $product => $confidence) {
                        $matchClass = 'high-match';
                        if ($confidence < 50) $matchClass = 'low-match';
                        elseif ($confidence < 80) $matchClass = 'medium-match';
                        ?>
                        <div class="recommendation">
                            <span class="product-name"><?php echo $product; ?></span>
                            <span class="confidence-score <?php echo $matchClass; ?>">
                                <?php echo $confidence; ?>% match
                            </span>
                        </div>
                        <?php
                    }
                } else {
                    echo '<div class="no-recommendations">No recommendations found yet</div>';
                }
                ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>