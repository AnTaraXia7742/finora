<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display Dashboard.
     */
    public function index(): View
    {
        $userId = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | Total Income
        |--------------------------------------------------------------------------
        */

        $income = Transaction::query()

            ->where('user_id', $userId)

            ->where('type', 'income')

            ->sum('amount');

        /*
        |--------------------------------------------------------------------------
        | Total Expense
        |--------------------------------------------------------------------------
        */

        $expense = Transaction::query()

            ->where('user_id', $userId)

            ->where('type', 'expense')

            ->sum('amount');

        /*
        |--------------------------------------------------------------------------
        | Total Saving
        |--------------------------------------------------------------------------
        */

        $saving = Transaction::query()

            ->where('user_id', $userId)

            ->where('type', 'saving')

            ->sum('amount');

        /*
        |--------------------------------------------------------------------------
        | Balance
        |--------------------------------------------------------------------------
        */

        $balance =

            $income

            -

            $expense;

        /*
        |--------------------------------------------------------------------------
        | Recent Transactions
        |--------------------------------------------------------------------------
        */

        $recentTransactions = Transaction::query()

            ->with('category')

            ->where('user_id', $userId)

            ->latest('transaction_date')

            ->take(5)

            ->get();

            /*
|--------------------------------------------------------------------------
| Monthly Income vs Expense
|--------------------------------------------------------------------------
*/

$monthlyData = Transaction::query()

    ->select(

        DB::raw('MONTH(transaction_date) as month'),

        DB::raw("
            SUM(
                CASE
                    WHEN type='income'
                    THEN amount
                    ELSE 0
                END
            ) as income
        "),

        DB::raw("
            SUM(
                CASE
                    WHEN type='expense'
                    THEN amount
                    ELSE 0
                END
            ) as expense
        ")

    )

    ->where('user_id', $userId)

    ->whereYear(

        'transaction_date',

        now()->year

    )

    ->groupBy(

        DB::raw('MONTH(transaction_date)')

    )

    ->orderBy(

        DB::raw('MONTH(transaction_date)')

    )

    ->get();

    /*
|--------------------------------------------------------------------------
| Expense by Category
|--------------------------------------------------------------------------
*/

$expenseByCategory = Transaction::query()

    ->join(
        'categories',
        'transactions.category_id',
        '=',
        'categories.id'
    )

    ->select(

        'categories.name',

        DB::raw('SUM(transactions.amount) as total')

    )

    ->where(
        'transactions.user_id',
        $userId
    )

    ->where(
        'transactions.type',
        'expense'
    )

    ->groupBy(
        'categories.name'
    )

    ->orderByDesc(
        'total'
    )

    ->get();

        return view(

            'dashboard',

compact(

    'income',

    'expense',

    'saving',

    'balance',

    'recentTransactions',

    'monthlyData',

    'expenseByCategory'

)

        );
    }
}