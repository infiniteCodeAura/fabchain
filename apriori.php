<?php
class AprioriAlgorithm {
    private $minSupport;
    private $minConfidence;
    
    public function __construct($minSupport = 0.05, $minConfidence = 0.3) {
        $this->minSupport = $minSupport;
        $this->minConfidence = $minConfidence;
    }
    
    public function findFrequentItemsets($transactions) {
        $frequentItemsets = [];
        
        // Step 1: Find frequent 1-itemsets
        $c1 = $this->countItems($transactions);
        $l1 = $this->getFrequentItemsets($c1, count($transactions));
        $frequentItemsets[1] = $l1;
        
        $k = 2;
        while (isset($frequentItemsets[$k-1]) && !empty($frequentItemsets[$k-1])) {
            $ck = $this->generateCandidates($frequentItemsets[$k-1], $k);
            $countK = $this->countItemsets($transactions, $ck);
            $lk = $this->getFrequentItemsets($countK, count($transactions));
            
            if (empty($lk)) break;
            
            $frequentItemsets[$k] = $lk;
            $k++;
        }
        
        return $frequentItemsets;
    }
    
    public function generateAssociationRules($frequentItemsets, $transactionsCount) {
        $rules = [];
        
        foreach ($frequentItemsets as $k => $itemsets) {
            if ($k < 2) continue;
            
            foreach ($itemsets as $itemset => $support) {
                $items = explode(',', $itemset);
                
                // Generate all possible subsets
                $subsets = $this->generateSubsets($items);
                
                foreach ($subsets as $antecedent) {
                    $consequent = array_diff($items, $antecedent);
                    
                    if (empty($consequent)) continue;
                    
                    $antecedentKey = implode(',', $antecedent);
                    $consequentKey = implode(',', $consequent);
                    
                    // Calculate confidence
                    $antecedentSupport = $this->getItemsetSupport($frequentItemsets, $antecedent);
                    $confidence = $support / $antecedentSupport;
                    
                    if ($confidence >= $this->minConfidence) {
                        $rules[] = [
                            'antecedent' => $antecedent,
                            'consequent' => array_values($consequent),
                            'confidence' => round($confidence, 3),
                            'support' => round($support / $transactionsCount, 3)
                        ];
                    }
                }
            }
        }
        
        // Sort by confidence
        usort($rules, function($a, $b) {
            return $b['confidence'] <=> $a['confidence'];
        });
        
        return $rules;
    }
    
    private function countItems($transactions) {
        $count = [];
        foreach ($transactions as $transaction) {
            foreach ($transaction as $item) {
                if (!isset($count[$item])) {
                    $count[$item] = 0;
                }
                $count[$item]++;
            }
        }
        return $count;
    }
    
    private function getFrequentItemsets($itemsets, $totalTransactions) {
        $frequent = [];
        foreach ($itemsets as $itemset => $count) {
            $support = $count / $totalTransactions;
            if ($support >= $this->minSupport) {
                $frequent[$itemset] = $count;
            }
        }
        return $frequent;
    }
    
    private function generateCandidates($previousFrequent, $k) {
        $candidates = [];
        $items = array_keys($previousFrequent);
        $n = count($items);
        
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $items1 = explode(',', $items[$i]);
                $items2 = explode(',', $items[$j]);
                
                // Check if first k-2 items are equal
                $mergeable = true;
                for ($m = 0; $m < $k - 2; $m++) {
                    if ($items1[$m] != $items2[$m]) {
                        $mergeable = false;
                        break;
                    }
                }
                
                if ($mergeable) {
                    $newCandidate = array_merge($items1, [$items2[$k-2]]);
                    sort($newCandidate);
                    $candidates[] = $newCandidate;
                }
            }
        }
        
        return $candidates;
    }
    
    private function countItemsets($transactions, $candidates) {
        $count = [];
        foreach ($candidates as $candidate) {
            $key = implode(',', $candidate);
            $count[$key] = 0;
            
            foreach ($transactions as $transaction) {
                if ($this->isSubset($candidate, $transaction)) {
                    $count[$key]++;
                }
            }
        }
        return $count;
    }
    
    private function isSubset($subset, $set) {
        return count(array_intersect($subset, $set)) == count($subset);
    }
    
    private function generateSubsets($items) {
        $n = count($items);
        $subsets = [];
        $total = 1 << $n; // 2^n
        
        for ($i = 1; $i < $total - 1; $i++) {
            $subset = [];
            for ($j = 0; $j < $n; $j++) {
                if ($i & (1 << $j)) {
                    $subset[] = $items[$j];
                }
            }
            $subsets[] = $subset;
        }
        
        return $subsets;
    }
    
    private function getItemsetSupport($frequentItemsets, $items) {
        $key = implode(',', $items);
        foreach ($frequentItemsets as $level => $itemsets) {
            if (isset($itemsets[$key])) {
                return $itemsets[$key];
            }
        }
        return 0;
    }
}
?>