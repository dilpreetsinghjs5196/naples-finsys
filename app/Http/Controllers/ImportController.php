<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;
use App\Models\Account;
use App\Models\Vendor;
use App\Models\VendorBalance;
use App\Models\Transaction;
use App\Models\TransactionLine;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class ImportController extends Controller
{
    public function showForm()
    {
        return view('reports.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'pl_file' => 'required|file|mimes:pdf',
            'bs_file' => 'required|file|mimes:pdf',
            'vendor_file' => 'required|file|mimes:pdf',
        ]);

        $parser = new Parser();
        $results = [
            'pl' => [],
            'bs' => [],
            'ap' => []
        ];

        try {
            // 1. Process Profit & Loss
            $plPdf = $parser->parseFile($request->file('pl_file')->getPathname());
            $results['pl'] = $this->parsePL($plPdf->getText());

            // 2. Process Balance Sheet
            $bsPdf = $parser->parseFile($request->file('bs_file')->getPathname());
            $results['bs'] = $this->parseBS($bsPdf->getText());

            // 3. Process Vendor Balances
            $apPdf = $parser->parseFile($request->file('vendor_file')->getPathname());
            $results['ap'] = $this->parseVendor($apPdf->getText());

            // 4. Update Database
            $this->updateDatabase($results);

            return redirect()->route('dashboard')->with('success', 'Financial data imported and dashboard updated successfully.');

        } catch (\Exception $e) {
            Log::error("Import Error: " . $e->getMessage());
            return back()->with('error', 'Error parsing files: ' . $e->getMessage());
        }
    }

    private function parsePL($text)
    {
        $data = ['operating_expenses' => 0, 'other_expenses' => 0, 'net_income' => 0];

        // 1. Operating Expenses
        // Try exact labels first, but fall back to large gaps
        if (preg_match('/Total Operating Expenses[\s\S]*?([-\d,]+\.\d{2})/', $text, $matches)) {
            $data['operating_expenses'] = $this->cleanNumber($matches[1]);
        }

        // 2. Other Expenses
        if (preg_match('/Total(?: for)? Other Expenses[\s\S]*?([-\d,]+\.\d{2})/', $text, $matches)) {
            $data['other_expenses'] = $this->cleanNumber($matches[1]);
        }

        // 3. Total Expenses (Fallback)
        if (preg_match('/Total Expenses[\s\S]*?([-\d,]+\.\d{2})/', $text, $matches)) {
            $data['total_expenses'] = $this->cleanNumber($matches[1]);
        }

        // 4. Net Income
        if (preg_match('/Net Income[\s\S]*?([-]?[\d,]+\.\d{2})/', $text, $matches)) {
            $data['net_income'] = $this->cleanNumber($matches[1]);
        }

        // Logic Fix: If we miss Operating Expenses but have Total and Other, calculate it.
        if ($data['operating_expenses'] == 0 && isset($data['total_expenses'])) {
            $data['operating_expenses'] = $data['total_expenses'] - $data['other_expenses'];
        }

        return $data;
    }

    private function parseBS($text)
    {
        $data = ['cash' => 0];

        // "Total Checking/Savings 1,446.18" (Standard QuickBooks)
        if (preg_match('/Total Checking\/Savings[\s\S]*?([-\d,]+\.\d{2})/', $text, $matches)) {
            $data['cash'] = $this->cleanNumber($matches[1]);
        }
        // "Cash & Bank Total"
        elseif (preg_match('/Cash\s*&?\s*Bank\s*Total[\s\S]*?([-\d,]+\.\d{2})/i', $text, $matches)) {
            $data['cash'] = $this->cleanNumber($matches[1]);
        }
        // "Cash $1,446.18" (Mashed pattern seen in debug)
        elseif (preg_match('/Cash\s*\$([-\d,]+\.\d{2})/i', $text, $matches)) {
            $data['cash'] = $this->cleanNumber($matches[1]);
        }

        return $data;
    }

    private function parseVendor($text)
    {
        $vendors = [];

        // Pattern: Total for [Name] [Number]
        if (preg_match_all('/Total for\s+(.*?)\s*([-]?[\d,]+\.\d{2})/', $text, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                // Name often has a trailing $ because it touches the Amount's $.
                // e.g. "Build$830..."
                $name = trim($m[1], " \t\n\r\0\x0B$"); // Trim whitespace AND '$'
                $amount = $this->cleanNumber($m[2]);
                $vendors[$name] = $amount; // Overwrite to keep last found (assuming summary is at bottom)
            }
        }

        // Convert to array
        $final = [];
        foreach ($vendors as $name => $bal) {
            $final[] = ['name' => $name, 'balance' => $bal];
        }
        return $final;
    }

    private function cleanNumber($str)
    {
        return floatval(str_replace(',', '', $str));
    }

    private function updateDatabase($data)
    {
        // 1. Clear current State (Snapshot approach)
        // We really shouldn't delete ALL transactions if this is a real system, 
        // but for this specific "File changes every time" dashboard request, it ensures accuracy.
        // 1. Clear current State (Snapshot approach)
        Schema::disableForeignKeyConstraints();
        TransactionLine::truncate();
        Transaction::truncate();
        VendorBalance::truncate();
        Schema::enableForeignKeyConstraints();
        // Vendor::truncate(); // Don't truncate vendors, just find/create

        $now = Carbon::now();
        $importDate = $now->format('Y-m-d');

        // 2. Insert P&L Data
        $opExp = Account::firstOrCreate(['name' => 'Operating Expenses'], ['type' => 'Expense', 'code' => '6000']);
        $otherExp = Account::firstOrCreate(['name' => 'Other Expenses'], ['type' => 'Expense', 'code' => '7000']);
        $sales = Account::firstOrCreate(['name' => 'Sales/Revenue'], ['type' => 'Income', 'code' => '4000']);

        // Transaction for Expenses
        $t1 = Transaction::create(['txn_date' => $importDate, 'doc_no' => 'IMP-PL', 'source' => 'Import']);

        if ($data['pl']['operating_expenses'] != 0) {
            TransactionLine::create([
                'transaction_id' => $t1->id,
                'account_id' => $opExp->id,
                'debit' => $data['pl']['operating_expenses'],
                'credit' => 0
            ]);
        }
        if ($data['pl']['other_expenses'] != 0) {
            TransactionLine::create([
                'transaction_id' => $t1->id,
                'account_id' => $otherExp->id,
                'debit' => $data['pl']['other_expenses'],
                'credit' => 0
            ]);
        }

        // Calculate needed Income to hit Net Income target
        // Net = Income - Expenses
        // Income = Net + Expenses
        $totalExpenses = $data['pl']['operating_expenses'] + $data['pl']['other_expenses'];
        $netIncome = $data['pl']['net_income'];
        $neededIncome = $netIncome + $totalExpenses;

        if ($neededIncome != 0) {
            TransactionLine::create([
                'transaction_id' => $t1->id,
                'account_id' => $sales->id,
                'debit' => 0,
                'credit' => $neededIncome // Credit is income
            ]);
        }

        // 3. Insert Balance Sheet Data (Cash)
        $bank = Account::firstOrCreate(['name' => 'Cash & Bank'], ['type' => 'Bank', 'code' => '1000']);
        $t2 = Transaction::create(['txn_date' => $importDate, 'doc_no' => 'IMP-BS', 'source' => 'Import']);
        TransactionLine::create([
            'transaction_id' => $t2->id,
            'account_id' => $bank->id,
            'debit' => $data['bs']['cash'],
            'credit' => 0
        ]);

        // 4. Insert Vendor Balances
        foreach ($data['ap'] as $v) {
            $vendor = Vendor::firstOrCreate(['name' => $v['name']]);
            VendorBalance::create([
                'vendor_id' => $vendor->id,
                'as_of' => $importDate,
                'open_balance' => $v['balance']
            ]);
        }
    }

    public function truncate()
    {
        try {
            Schema::disableForeignKeyConstraints();
            TransactionLine::truncate();
            Transaction::truncate();
            VendorBalance::truncate();
            Schema::enableForeignKeyConstraints();

            return redirect()->route('import.form')->with('success', 'All financial data has been truncated successfully.');
        } catch (\Exception $e) {
            Log::error("Truncate Error: " . $e->getMessage());
            return back()->with('error', 'Error truncating data: ' . $e->getMessage());
        }
    }
}
