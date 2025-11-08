<?php
// display_recommendations.php
function displayProductRecommendations($currentProduct, $conn) {
    include('recommendation_engine.php');
    $engine = new RecommendationEngine($conn);
    $recommendations = $engine->getProductRecommendations($currentProduct, 4);
    
    if (empty($recommendations)) {
        // Show default popular fabrics if no recommendations
        echo '
        <div class="recommendations-section" style="margin: 40px 0;">
            <h3 style="color: #333; margin-bottom: 20px; text-align: center; font-size: 1.5rem;">
                <i class="fa-solid fa-star" style="color: #ffd700; margin-right: 10px;"></i>
                Popular Fabrics
            </h3>
            <div class="products" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <div class="item" style="background: white; border-radius: 10px; padding: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                    <div class="thumbnail">
                        <a href="cotton.php"><img src="./Images/cotton.jpeg" alt="cotton" style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px;"></a>
                    </div>
                    <div class="content">
                        <h3 style="margin: 10px 0; font-size: 1rem;"><a href="cotton.php" style="color: #333; text-decoration: none;">Cotton Fabric</a></h3>
                    </div>
                </div>
                <div class="item" style="background: white; border-radius: 10px; padding: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                    <div class="thumbnail">
                        <a href="linen.php"><img src="./Images/linen.jpeg" alt="linen" style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px;"></a>
                    </div>
                    <div class="content">
                        <h3 style="margin: 10px 0; font-size: 1rem;"><a href="linen.php" style="color: #333; text-decoration: none;">Linen Fabric</a></h3>
                    </div>
                </div>
            </div>
        </div>';
        return;
    }
    
    // Display smart recommendations with actual product data
    echo '
    <div class="recommendations-section" style="margin: 40px 0; padding: 30px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 15px; border-left: 5px solid #667eea;">
        <h3 style="color: #333; margin-bottom: 25px; font-size: 1.4rem; display: flex; align-items: center; justify-content: center;">
            <i class="fa-solid fa-people-arrows" style="margin-right: 12px; color: #667eea;"></i>
            Customers Also Bought
        </h3>
        <div class="recommendation-products" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">';
    
    foreach ($recommendations as $productName => $confidence) {
        $productDetails = $engine->getProductDetails($productName);
        $matchClass = 'high-match';
        if ($confidence < 50) $matchClass = 'low-match';
        elseif ($confidence < 80) $matchClass = 'medium-match';
        
        $backgroundColor = $matchClass === 'high-match' ? '#d4edda' : ($matchClass === 'medium-match' ? '#fff3cd' : '#f8d7da');
        $textColor = $matchClass === 'high-match' ? '#155724' : ($matchClass === 'medium-match' ? '#856404' : '#721c24');
        
        $productImage = $productDetails ? $productDetails['product_Image'] : './Images/fabric-default.jpeg';
        $productPrice = $productDetails ? '$' . $productDetails['price'] : '';
        $productLink = $productDetails ? 'productDetails.php?id=' . $productDetails['id'] : '#';
        
        echo '
            <div class="recommended-product" style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                <div style="text-align: center; margin-bottom: 15px;">
                    <img src="' . $productImage . '" alt="' . $productName . '" style="width: 100%; height: 180px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;">
                    <h4 style="margin: 10px 0; color: #333; font-size: 1.1rem;">' . htmlspecialchars($productName) . ' Fabric</h4>
                    <p style="color: #667eea; font-weight: 600; margin: 5px 0;">' . $productPrice . '</p>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <a href="' . $productLink . '" style="background: #667eea; color: white; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 0.9rem;">
                        View Details
                    </a>
                    <span style="font-size: 0.9rem; padding: 6px 12px; border-radius: 20px; font-weight: 700; background: ' . $backgroundColor . '; color: ' . $textColor . ';">
                        ' . $confidence . '% match
                    </span>
                </div>
            </div>';
    }
    
    echo '
        </div>
        <p style="text-align: center; margin-top: 20px; color: #6c757d; font-size: 0.9rem;">
            <i class="fa-solid fa-brain" style="margin-right: 5px;"></i>
            Smart recommendations powered by AI
        </p>
    </div>';
}
?>