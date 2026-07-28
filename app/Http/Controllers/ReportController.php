<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Exports\TransactionsExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    /**
     * Display Financial Report.
     */
public function index(): View
{
    $query = Transaction::query()

        ->with('category')

        ->where('user_id', Auth::id());

    /*
    |--------------------------------------------------------------------------
    | Filter Type
    |--------------------------------------------------------------------------
    */

    if (request('type')) {

        $query->where(

            'type',

            request('type')

        );

    }

    /*
    |--------------------------------------------------------------------------
    | Filter Category
    |--------------------------------------------------------------------------
    */

    if (request('category')) {

        $query->where(

            'category_id',

            request('category')

        );

    }

    
    /*
    |--------------------------------------------------------------------------
    | Date From
    |--------------------------------------------------------------------------
    */

    if (request('from')) {

        $query->whereDate(

            'transaction_date',

            '>=',

            request('from')

        );

    }

    /*
    |--------------------------------------------------------------------------
    | Date Until
    |--------------------------------------------------------------------------
    */

    if (request('until')) {

        $query->whereDate(

            'transaction_date',

            '<=',

            request('until')

        );

    }


    /*
|--------------------------------------------------------------------------
| Report Summary
|--------------------------------------------------------------------------
*/

$summaryQuery = clone $query;

$income = (clone $summaryQuery)

    ->where('type', 'income')

    ->sum('amount');

$expense = (clone $summaryQuery)

    ->where('type', 'expense')

    ->sum('amount');

$saving = (clone $summaryQuery)

    ->where('type', 'saving')

    ->sum('amount');

$balance =

    $income

    -

    $expense;

    $transactions = $query

        ->latest('transaction_date')

        ->paginate(15)

        ->withQueryString();

    $categories = \App\Models\Category::query()

        ->where('user_id', Auth::id())

        ->where('is_active', true)

        ->orderBy('name')

        ->get();

    return view(

        'reports.index',

        compact(

            'transactions',

            'categories',

            'income',

            'expense',

            'saving',

            'balance'

        )

    );
}

/*
|--------------------------------------------------------------------------
| Export PDF
|--------------------------------------------------------------------------
*/

public function exportPdf(Request $request)
{
    $query = Transaction::query()

        ->with('category')

        ->where('user_id', Auth::id());

    if ($request->filled('from')) {

        $query->whereDate(
            'transaction_date',
            '>=',
            $request->from
        );

    }

    if ($request->filled('until')) {

        $query->whereDate(
            'transaction_date',
            '<=',
            $request->until
        );

    }

    if ($request->filled('type')) {

        $query->where(
            'type',
            $request->type
        );

    }

    if ($request->filled('category')) {

        $query->where(
            'category_id',
            $request->category
        );

    }

    $transactions = $query

        ->latest('transaction_date')

        ->get();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(

        'reports.pdf',

        compact('transactions')

    );

    return $pdf->download('report.pdf');
    
}
/*
|--------------------------------------------------------------------------
| Export Excel
|--------------------------------------------------------------------------
*/

public function exportExcel(Request $request)
{
    return \Maatwebsite\Excel\Facades\Excel::download(
        new \App\Exports\TransactionsExport($request),
        'transactions.xlsx'
    );
}

}