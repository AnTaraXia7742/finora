<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /**
     * ==========================================================
     * Display Transaction List
     * ==========================================================
     */

    public function index(): View
    {
        $userId = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | Transaction Query
        |--------------------------------------------------------------------------
        */

        $transactions = Transaction::query()

            ->with('category')

            ->where('user_id', $userId)

            ->when(request('search'), function ($query) {

                $query->where(function ($q) {

                    $q->where(
                        'title',
                        'like',
                        '%' . request('search') . '%'
                    )

                    ->orWhere(
                        'description',
                        'like',
                        '%' . request('search') . '%'
                    );

                });

            })

            ->when(request('type'), function ($query) {

                $query->where(
                    'type',
                    request('type')
                );

            })

            ->when(request('category'), function ($query) {

                $query->where(
                    'category_id',
                    request('category')
                );

            })

            ->when(request('date'), function ($query) {

                $query->whereDate(
                    'transaction_date',
                    request('date')
                );

            })

            ->when(request('period'), function ($query) {

                switch (request('period')) {

                    case 'today':

                        $query->whereDate(
                            'transaction_date',
                            today()
                        );

                        break;

                    case 'week':

                        $query->whereBetween(
                            'transaction_date',
                            [
                                now()->startOfWeek(),
                                now()->endOfWeek(),
                            ]
                        );

                        break;

                    case 'month':

                        $query

                            ->whereMonth(
                                'transaction_date',
                                now()->month
                            )

                            ->whereYear(
                                'transaction_date',
                                now()->year
                            );

                        break;
                }

            })

            ->latest('transaction_date')

            ->paginate(10)

            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Categories
        |--------------------------------------------------------------------------
        */

        $categories = Category::query()

            ->where('user_id', $userId)

            ->orderBy('type')

            ->orderBy('name')

            ->get();

        /*
        |--------------------------------------------------------------------------
        | Summary
        |--------------------------------------------------------------------------
        */
                $income = Transaction::query()
            ->where('user_id', $userId)
            ->where('type', 'income')
            ->sum('amount');

        $expense = Transaction::query()
            ->where('user_id', $userId)
            ->where('type', 'expense')
            ->sum('amount');

        $saving = Transaction::query()
            ->where('user_id', $userId)
            ->where('type', 'saving')
            ->sum('amount');

        /*
        |--------------------------------------------------------------------------
        | Financial Summary
        |--------------------------------------------------------------------------
        */

        $availableBalance = $income - $expense - $saving;

        $netWorth = $income - $expense;

        /*
        |--------------------------------------------------------------------------
        | Statistics
        |--------------------------------------------------------------------------
        */

        $totalTransactions = Transaction::query()
            ->where('user_id', $userId)
            ->count();

        $averageTransaction = Transaction::query()
            ->where('user_id', $userId)
            ->avg('amount') ?? 0;

        $largestExpense = Transaction::query()
            ->where('user_id', $userId)
            ->where('type', 'expense')
            ->max('amount') ?? 0;

        $savingRate = $income > 0
            ? round(($saving / $income) * 100, 1)
            : 0;

        $expenseRatio = $income > 0
            ? round(($expense / $income) * 100, 1)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Last 30 Days Analytics
        |--------------------------------------------------------------------------
        */

        $last30Income = Transaction::query()
            ->where('user_id', $userId)
            ->where('type', 'income')
            ->where('transaction_date', '>=', now()->subDays(30))
            ->sum('amount');

        $last30Expense = Transaction::query()
            ->where('user_id', $userId)
            ->where('type', 'expense')
            ->where('transaction_date', '>=', now()->subDays(30))
            ->sum('amount');

        $last30Saving = Transaction::query()
            ->where('user_id', $userId)
            ->where('type', 'saving')
            ->where('transaction_date', '>=', now()->subDays(30))
            ->sum('amount');

        /*
        |--------------------------------------------------------------------------
        | Monthly Trend Chart
        |--------------------------------------------------------------------------
        */

        $monthlyTransactions = Transaction::query()
            ->where('user_id', $userId)
            ->selectRaw('
                MONTH(transaction_date) as month,
                type,
                SUM(amount) as total
            ')
            ->groupBy('month', 'type')
            ->orderBy('month')
            ->get();

        $months = [
            'Jan',
            'Feb',
            'Mar',
            'Apr',
            'May',
            'Jun',
            'Jul',
            'Aug',
            'Sep',
            'Oct',
            'Nov',
            'Dec'
        ];

        $incomeChart = array_fill(0, 12, 0);
        $expenseChart = array_fill(0, 12, 0);
        $savingChart = array_fill(0, 12, 0);

        foreach ($monthlyTransactions as $item) {

            $index = $item->month - 1;

            if ($item->type === 'income') {
                $incomeChart[$index] = (float) $item->total;
            }

            if ($item->type === 'expense') {
                $expenseChart[$index] = (float) $item->total;
            }

            if ($item->type === 'saving') {
                $savingChart[$index] = (float) $item->total;
            }

        }

        /*
        |--------------------------------------------------------------------------
        | Expense by Category
        |--------------------------------------------------------------------------
        */
                /*
        |--------------------------------------------------------------------------
        | Analytics
        |--------------------------------------------------------------------------
        */

        /*
        |--------------------------------------------------------------------------
        | Expense by Category
        |--------------------------------------------------------------------------
        */

        $categoryData = Transaction::query()

            ->join(
                'categories',
                'transactions.category_id',
                '=',
                'categories.id'
            )

            ->where('transactions.user_id', $userId)

            ->where('transactions.type', 'expense')

            ->selectRaw('categories.name as category')

            ->selectRaw('SUM(transactions.amount) as total')

            ->groupBy('categories.name')

            ->orderByDesc('total')

            ->get();

        $categoryLabels = $categoryData
            ->pluck('category')
            ->toArray();

        $categoryTotals = $categoryData
            ->pluck('total')
            ->map(fn ($value) => (float) $value)
            ->toArray();



        /*
        |--------------------------------------------------------------------------
        | Last 30 Days
        |--------------------------------------------------------------------------
        */

        $last30Income = Transaction::query()

            ->where('user_id', $userId)

            ->where('type', 'income')

            ->where(
                'transaction_date',
                '>=',
                now()->subDays(30)
            )

            ->sum('amount');



        $last30Expense = Transaction::query()

            ->where('user_id', $userId)

            ->where('type', 'expense')

            ->where(
                'transaction_date',
                '>=',
                now()->subDays(30)
            )

            ->sum('amount');



        $last30Saving = Transaction::query()

            ->where('user_id', $userId)

            ->where('type', 'saving')

            ->where(
                'transaction_date',
                '>=',
                now()->subDays(30)
            )

            ->sum('amount');



        /*
        |--------------------------------------------------------------------------
        | Financial Health
        |--------------------------------------------------------------------------
        */

        $healthScore = 100;

        if ($expenseRatio > 70) {

            $healthScore -= 35;

        } elseif ($expenseRatio > 50) {

            $healthScore -= 20;

        }

        if ($savingRate < 10) {

            $healthScore -= 30;

        } elseif ($savingRate < 20) {

            $healthScore -= 15;

        }

        $healthScore = max(
            0,
            min(100, $healthScore)
        );



        if ($healthScore >= 80) {

            $healthStatus = 'Excellent';

        } elseif ($healthScore >= 60) {

            $healthStatus = 'Good';

        } elseif ($healthScore >= 40) {

            $healthStatus = 'Fair';

        } else {

            $healthStatus = 'Poor';

        }

/*
|--------------------------------------------------------------------------
| AI Financial Insight
|--------------------------------------------------------------------------
*/

$topExpense = Transaction::query()
    ->join('categories', 'transactions.category_id', '=', 'categories.id')
    ->where('transactions.user_id', $userId)
    ->where('transactions.type', 'expense')
    ->selectRaw('categories.name')
    ->selectRaw('SUM(transactions.amount) as total')
    ->groupBy('categories.name')
    ->orderByDesc('total')
    ->first();

$topExpenseCategory = $topExpense->name ?? '-';

$monthlyExpense = Transaction::query()
    ->where('user_id', $userId)
    ->where('type', 'expense')
    ->whereMonth('transaction_date', now()->month)
    ->sum('amount');

$lastMonthExpense = Transaction::query()
    ->where('user_id', $userId)
    ->where('type', 'expense')
    ->whereMonth('transaction_date', now()->subMonth()->month)
    ->whereYear('transaction_date', now()->subMonth()->year)
    ->sum('amount');

$expenseGrowth = 0;

if ($lastMonthExpense > 0) {

    $expenseGrowth = round(
        (($monthlyExpense - $lastMonthExpense) / $lastMonthExpense) * 100,
        1
    );

}

/*
|--------------------------------------------------------------------------
| AI Recommendation
|--------------------------------------------------------------------------
*/

$recommendation = [];

if ($expenseGrowth > 15) {

    $recommendation[] =
        "Spending increased {$expenseGrowth}% compared to last month.";

}

if ($savingRate >= 20) {

    $recommendation[] =
        "Your saving rate is good.";

}

if ($expenseRatio > 60) {

    $recommendation[] =
        "Reduce unnecessary expenses.";

}

$recommendation[] =
    "Biggest expense: {$topExpenseCategory}.";


        /*
        |--------------------------------------------------------------------------
        | Insight Card
        |--------------------------------------------------------------------------
        */

        if ($savingRate >= 20) {

            $financialInsight =
                'Excellent saving habit. Keep investing consistently.';

        } elseif ($expenseRatio >= 80) {

            $financialInsight =
                'Your expenses are very high compared to your income.';

        } elseif ($expenseRatio >= 60) {

            $financialInsight =
                'Try reducing non-essential expenses to improve cash flow.';

        } else {

            $financialInsight =
                'Your financial condition is stable. Keep maintaining your budget.';

        }
                /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */

        return view(
            'transactions.index',
            compact(
                // Transactions
                'transactions',
                'categories',

                // Summary
                'income',
                'expense',
                'saving',
                'availableBalance',
                'netWorth',

                // Statistics
                'totalTransactions',
                'averageTransaction',
                'largestExpense',
                'savingRate',
                'expenseRatio',

                // Monthly Trend
                'months',
                'incomeChart',
                'expenseChart',
                'savingChart',

                // Expense Category
                'categoryLabels',
                'categoryTotals',

                // Last 30 Days
                'last30Income',
                'last30Expense',
                'last30Saving',

                // Health
                'healthScore',
                'healthStatus',

                'topExpenseCategory',
        'expenseGrowth',
        'recommendation',


                // Insight
                'financialInsight'
            )
        );
    }

    /**
     * ==========================================================
     * Create
     * ==========================================================
     */

    public function create(): View
    {
        $categories = Category::query()
            ->where('user_id', Auth::id())
            ->where('is_active', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view(
            'transactions.create',
            compact('categories')
        );
    }

    /**
     * ==========================================================
     * Store
     * ==========================================================
     */

    public function store(
        StoreTransactionRequest $request
    ): RedirectResponse {

        $data = $request->validated();

        $data['user_id'] = Auth::id();

        if ($request->hasFile('attachment')) {

            $data['attachment'] = $request
                ->file('attachment')
                ->store(
                    'transactions',
                    'public'
                );

        }

        Transaction::create($data);

        return redirect()
            ->route('transactions.index')
            ->with(
                'success',
                'Transaction created successfully.'
            );
    }

    /**
     * ==========================================================
     * Show
     * ==========================================================
     */

    public function show(
        Transaction $transaction
    ): View {

        $this->authorizeOwner($transaction);

        $transaction->load('category');

        return view(
            'transactions.show',
            compact('transaction')
        );
    }

    /**
     * ==========================================================
     * Edit
     * ==========================================================
     */

    public function edit(
        Transaction $transaction
    ): View {

        $this->authorizeOwner($transaction);

        $categories = Category::query()
            ->where('user_id', Auth::id())
            ->where('is_active', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view(
            'transactions.edit',
            compact(
                'transaction',
                'categories'
            )
        );
    }

    /**
     * ==========================================================
     * Update
     * ==========================================================
     */

    public function update(
        UpdateTransactionRequest $request,
        Transaction $transaction
    ): RedirectResponse {

        $this->authorizeOwner($transaction);

        $data = $request->validated();

        $data['user_id'] = Auth::id();

        if ($request->hasFile('attachment')) {

            if ($transaction->attachment) {

                Storage::disk('public')
                    ->delete(
                        $transaction->attachment
                    );

            }

            $data['attachment'] = $request
                ->file('attachment')
                ->store(
                    'transactions',
                    'public'
                );
        }

        $transaction->update($data);

        return redirect()
            ->route('transactions.index')
            ->with(
                'success',
                'Transaction updated successfully.'
            );
    }

    /**
     * ==========================================================
     * Destroy
     * ==========================================================
     */

    public function destroy(
        Transaction $transaction
    ): RedirectResponse {

        $this->authorizeOwner($transaction);

        if ($transaction->attachment) {

            Storage::disk('public')
                ->delete(
                    $transaction->attachment
                );

        }

        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with(
                'success',
                'Transaction deleted successfully.'
            );
    }

    /**
     * ==========================================================
     * Authorization
     * ==========================================================
     */

    private function authorizeOwner(
        Transaction $transaction
    ): void {

        abort_unless(
            $transaction->user_id === Auth::id(),
            403
        );
    }
}