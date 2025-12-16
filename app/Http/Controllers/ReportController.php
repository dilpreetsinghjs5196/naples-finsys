<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Models\TransactionLine;
use App\Models\VendorBalance;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function dashboard(Request $request)
    {

        // 1. Net Income (Income - Expenses)
        // Calculated from TransactionLines where Account Type is Income/Expense
        $income = TransactionLine::whereHas('account', function ($q) {
            $q->where('type', 'Income');
        })->sum(DB::raw('credit - debit')); // Income is Credit normal

        $expenses = TransactionLine::whereHas('account', function ($q) {
            $q->where('type', 'Expense');
        })->sum(DB::raw('debit - credit')); // Expense is Debit normal

        $netIncome = $income - $expenses;

        // 2. Total Expenses
        // Already calculated

        // 3. Cash & Bank Balance
        // Sum of 'Bank' accounts (Asset) - assuming they are Asset
        // Or specific accounts. Let's assume 'Bank' type or 'Asset' with code range.
        // Prompt says "Cash Balance".
        // We can query Account::where('type', 'Bank')
        $cashBalance = TransactionLine::whereHas('account', function ($q) {
            $q->where('type', 'Bank');
        })->sum(DB::raw('debit - credit'));

        // 4. Accounts Payable
        // Sum of vendor balances or AP account
        // Based on prompt "Vendor Balances / AP Aging"
        $apBalance = VendorBalance::sum('open_balance');
        // Or from AP account in GL
        // $apBalanceGL = TransactionLine::whereHas('account', fn($q) => $q->where('type', 'Accounts Payable'))->sum(DB::raw('credit - debit'));

        // Expense Composition Pie Chart
        $expenseByCategory = TransactionLine::whereHas('account', function ($q) {
            $q->where('type', 'Expense');
        })->join('accounts', 'transaction_lines.account_id', '=', 'accounts.id')
            ->select('accounts.name', DB::raw('sum(debit - credit) as total'))
            ->groupBy('accounts.name')
            ->orderByDesc('total')
            ->take(5) // Top 5
            ->get();

        // Vendor Balances
        $vendorBalances = VendorBalance::with('vendor')->orderByDesc('open_balance')->get();

        // Vendor Chart Data
        $vendorChartData = $vendorBalances->take(5)->map(function ($vb) {
            return [
                'name' => $vb->vendor->name,
                'balance' => $vb->open_balance
            ];
        });

        return view('reports.dashboard', compact(
            'netIncome',
            'expenses',
            'cashBalance',
            'apBalance',
            'expenseByCategory',
            'vendorBalances',
            'vendorChartData'
        ));
    }

    public function cash(Request $request)
    {
        $asOf = $request->input('as_of', date('Y-m-d'));
        // Fetch cash accounts and their balances up to date
        // Logic: Sum transaction lines for each Bank account <= date
        $cashAccounts = Account::where('type', 'Bank')->get()->map(function ($account) use ($asOf) {
            $balance = $account->transactionLines()
                ->whereHas('transaction', fn($q) => $q->where('txn_date', '<=', $asOf))
                ->sum(DB::raw('debit - credit'));
            $account->calculated_balance = $balance;
            return $account;
        });

        return view('reports.cash', compact('cashAccounts', 'asOf'));
    }

    public function profitLoss(Request $request)
    {
        $start = $request->input('start', date('Y-01-01'));
        $end = $request->input('end', date('Y-12-31')); // Default to full year

        // Helper to query lines
        $query = TransactionLine::whereHas('transaction', function ($q) use ($start, $end) {
            $q->whereBetween('txn_date', [$start, $end]);
        });

        // Get Income
        $incomes = (clone $query)->whereHas('account', fn($q) => $q->where('type', 'Income'))
            ->get()
            ->groupBy('account.name')
            ->map(fn($lines) => $lines->sum(fn($l) => $l->credit - $l->debit)); // Income = Credit - Debit

        // Get Expenses
        $expenses = (clone $query)->whereHas('account', fn($q) => $q->where('type', 'Expense'))
            ->get()
            ->groupBy('account.name')
            ->map(fn($lines) => $lines->sum(fn($l) => $l->debit - $l->credit)); // Expense = Debit - Credit

        $totalIncome = $incomes->sum();
        $totalExpenses = $expenses->sum();
        $netIncome = $totalIncome - $totalExpenses;

        return view('reports.profit_loss', compact(
            'incomes',
            'expenses',
            'totalIncome',
            'totalExpenses',
            'netIncome',
            'start',
            'end'
        ));
    }

    public function apAging(Request $request)
    {
        $vendors = VendorBalance::with('vendor')->get();
        return view('reports.ap_aging', compact('vendors'));
    }

    public function expensePie(Request $request)
    {
        // JSON API for creating the chart if needed, or inline in dashboard
        // Dashboard already passes the data.
        // If this route is separate:
        $start = $request->input('start', date('Y-01-01'));
        $end = $request->input('end', date('Y-m-d'));

        $data = TransactionLine::whereHas('account', function ($q) {
            $q->where('type', 'Expense');
        })->whereHas('transaction', function ($q) use ($start, $end) {
            $q->whereBetween('txn_date', [$start, $end]);
        })->join('accounts', 'transaction_lines.account_id', '=', 'accounts.id')
            ->select('accounts.name', DB::raw('sum(debit - credit) as total'))
            ->groupBy('accounts.name')
            ->get();

        return response()->json($data);
    }

    public function export($type)
    {
        if ($type === 'dashboard') {
            // Re-fetch data for the report
            // 1. Net Income (Income - Expenses)
            $income = TransactionLine::whereHas('account', function ($q) {
                $q->where('type', 'Income');
            })->sum(DB::raw('credit - debit'));

            $expenses = TransactionLine::whereHas('account', function ($q) {
                $q->where('type', 'Expense');
            })->sum(DB::raw('debit - credit'));

            $netIncome = $income - $expenses;

            // 3. Cash & Bank Balance
            $cashBalance = TransactionLine::whereHas('account', function ($q) {
                $q->where('type', 'Bank');
            })->sum(DB::raw('debit - credit'));

            // 4. Accounts Payable
            $apBalance = VendorBalance::sum('open_balance');

            // Expense Composition
            $expenseByCategory = TransactionLine::whereHas('account', function ($q) {
                $q->where('type', 'Expense');
            })->join('accounts', 'transaction_lines.account_id', '=', 'accounts.id')
                ->select('accounts.name', DB::raw('sum(debit - credit) as total'))
                ->groupBy('accounts.name')
                ->orderByDesc('total')
                ->take(5)
                ->get();

            // Vendor Balances
            $vendorBalances = VendorBalance::with('vendor')->orderByDesc('open_balance')->get();

            $pdf = Pdf::loadView('reports.dashboard_pdf', compact(
                'netIncome',
                'expenses',
                'cashBalance',
                'apBalance',
                'expenseByCategory',
                'vendorBalances'
            ));
            return $pdf->download('financial_dashboard_report.pdf');
        }
        return back();
    }
}
