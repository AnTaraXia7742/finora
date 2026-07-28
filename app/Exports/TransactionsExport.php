<?php

namespace App\Exports;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TransactionsExport implements FromCollection, WithHeadings
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = Transaction::query()

            ->with('category')

            ->where('user_id', Auth::id());

        if ($this->request->filled('from')) {

            $query->whereDate(
                'transaction_date',
                '>=',
                $this->request->from
            );

        }

        if ($this->request->filled('until')) {

            $query->whereDate(
                'transaction_date',
                '<=',
                $this->request->until
            );

        }

        if ($this->request->filled('type')) {

            $query->where(
                'type',
                $this->request->type
            );

        }

        if ($this->request->filled('category')) {

            $query->where(
                'category_id',
                $this->request->category
            );

        }

        return $query

            ->latest('transaction_date')

            ->get()

            ->map(function ($transaction) {

                return [

                    $transaction->title,

                    $transaction->category?->name,

                    ucfirst($transaction->type),

                    $transaction->amount,

                    $transaction->transaction_date,

                    $transaction->description,

                ];

            });

    }

    public function headings(): array
    {
        return [

            'Title',

            'Category',

            'Type',

            'Amount',

            'Transaction Date',

            'Description',

        ];
    }
}