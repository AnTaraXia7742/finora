<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TransactionsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $category = Category::query()

            ->where('user_id', Auth::id())

            ->where('name', $row['category'])

            ->first();

        if (!$category) {

            return null;

        }

        return new Transaction([

            'user_id' => Auth::id(),

            'category_id' => $category->id,

            'title' => $row['title'],

            'type' => strtolower($row['type']),

            'amount' => $row['amount'],

            'transaction_date' => $row['transaction_date'],

            'note' => $row['note'] ?? null,

        ]);
    }
}