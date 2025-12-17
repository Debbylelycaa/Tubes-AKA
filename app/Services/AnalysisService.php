<?php

namespace App\Services;

class AnalysisService
{
    public function analyzeIterative($transactions)
    {
        $startTime = microtime(true);
        $result = [];
        foreach ($transactions as $t) {
            $cat = $t['category'];
            $totalHarga = (int)$t['price'] * (int)$t['quantity'];

            $result[$cat] = ($result[$cat] ?? 0) + $totalHarga;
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
        if ($n <= 1) {
            if ($n === 1 && $transactions[0]['is_promo']) {
                return [$transactions[0]['category'] => 1];
            }
            return [];
        }

        $mid = floor($n / 2);
        $left = $this->recursiveLogic(array_slice($transactions, 0, $mid));
        $right = $this->recursiveLogic(array_slice($transactions, $mid));

        foreach ($right as $cat => $count) {
            $left[$cat] = ($left[$cat] ?? 0) + $count;
        }
        return $left;
    }
}
