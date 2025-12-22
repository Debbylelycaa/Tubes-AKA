<?php

namespace App\Services;

class AnalysisService
{
    public function analyzeIterative($transactions)
    {
        $startTime = microtime(true);
        $result = [];
        foreach ($transactions as $t) {
           if ($t['is_promo']) {
                $cat = $t['category'];
                $totalHarga = (int)$t['price'] * (int)$t['quantity'];
                $result[$cat] = ($result[$cat] ?? 0) + $totalHarga;
            }
        }
        $endTime = microtime(true);
        return ['data' => $result, 'time' => $endTime - $startTime];
    }

    public function analyzeRecursive($transactions)
    {
        $startTime = microtime(true);
        $resultData = $this->recursiveLogic($transactions);
        $endTime = microtime(true);
        return ['data' => $resultData, 'time' => $endTime - $startTime];
    }

    private function recursiveLogic($transactions)
    {
        $n = count($transactions);

        // Base Case
        if ($n === 0) {
            return [];
        }
        if ($n === 1) {
            $t = $transactions[0];
            if ($t['is_promo']) {
                $total = (int)$t['price'] * (int)$t['quantity'];
                return [$t['category'] => $total];
            }
            return [];
        }

        // Divide
        $mid = floor($n / 2);
        $left = $this->recursiveLogic(array_slice($transactions, 0, $mid));
        $right = $this->recursiveLogic(array_slice($transactions, $mid));

        // Combine (Merge Results)
        foreach ($right as $cat => $total) {
            $left[$cat] = ($left[$cat] ?? 0) + $total;
        }
        return $left;
    }
}
