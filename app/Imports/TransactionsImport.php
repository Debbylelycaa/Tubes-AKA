<?php

namespace App\Imports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TransactionsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Transaction([
        'transaction_id'   => $row['transaction_id'],
            'user_id'          => $row['user_id'],
            'product'          => $row['product'],
            'category'         => $row['category'],
            'quantity'         => (int)$row['quantity'],
            'price'            => (int)$row['price'],
            'is_promo'         => filter_var($row['is_promo'], FILTER_VALIDATE_BOOLEAN),
            'transaction_time' => $row['transaction_time'],
        ]);
    }
}
