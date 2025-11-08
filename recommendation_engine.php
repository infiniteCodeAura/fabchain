<?php
include('apriori.php');

class RecommendationEngine {
    private $db;
    
    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }
    
    public function getRealPurchaseHistory() {
        // Use your actual order_product and addproduct tables
        $query = "SELECT 
                    op.order_id,
                    GROUP_CONCAT(ap.product_name) as products
                  FROM order_product op
                  JOIN addproduct ap ON op.product_id = ap.id
                  GROUP BY op.order_id
                  LIMIT 100";
        
        $result = $this->db->query($query);
        $transactions = [];
        
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $transactions[] = explode(',', $row['products']);
            }
            return $transactions;
        }
        
        // If no order data yet, use sample fabric data
        return $this->getSampleFabricData();
    }
    
    private function getSampleFabricData() {
        // Sample data based on your fabric store
        return [
            ['Silk', 'Dhaka', 'Cotton'],
            ['Wool', 'Pashmina', 'Silk'],
            ['Silk', 'Dhaka', 'Linen'],
            ['Cotton', 'Hemp'],
            ['Silk', 'Dhaka', 'Wool'],
            ['Wool', 'Pashmina'],
            ['Linen', 'Cotton'],
            ['Silk', 'Pashmina'],
            ['Dhaka', 'Cotton'],
            ['Wool', 'Linen'],
            ['Silk', 'Dhaka'],
            ['Pashmina', 'Silk'],
            ['Cotton', 'Linen', 'Hemp'],
            ['Wool', 'Pashmina', 'Dhaka']
        ];
    }
    
    public function getProductRecommendations($currentProduct, $limit = 5) {
        $transactions = $this->getRealPurchaseHistory();
        $apriori = new AprioriAlgorithm(0.05, 0.3);
        
        $frequentItemsets = $apriori->findFrequentItemsets($transactions);
        $rules = $apriori->generateAssociationRules($frequentItemsets, count($transactions));
        
        $recommendations = [];
        
        foreach ($rules as $rule) {
            if (in_array($currentProduct, $rule['antecedent'])) {
                $recommendedProducts = $rule['consequent'];
                
                foreach ($recommendedProducts as $product) {
                    if ($product === $currentProduct) continue;
                    
                    $confidencePercentage = round($rule['confidence'] * 100, 1);
                    
                    if (!isset($recommendations[$product]) || $confidencePercentage > $recommendations[$product]) {
                        $recommendations[$product] = $confidencePercentage;
                    }
                }
            }
        }
        
        arsort($recommendations);
        return array_slice($recommendations, 0, $limit);
    }
    
    // New method to get product image and details
    public function getProductDetails($productName) {
        $query = "SELECT id, product_name, product_Image, price, product_type 
                  FROM addproduct 
                  WHERE product_name LIKE '%$productName%' 
                  LIMIT 1";
        
        $result = $this->db->query($query);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
}
?>