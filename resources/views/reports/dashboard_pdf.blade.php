<!DOCTYPE html>
<html>

<head>
    <title>Financial Dashboard Report</title>
    <style>
        body {
            font-family: sans-serif;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .header p {
            margin: 5px 0 0;
            color: #666;
        }

        .section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .total-row td {
            font-weight: bold;
            border-top: 2px solid #ddd;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Financial Dashboard Report</h1>
        <p>Date: {{ date('Y-m-d') }}</p>
    </div>

    <div class="section">
        <div class="section-title">Financial Summary</div>
        <table>
            <thead>
                <tr>
                    <th>Metric</th>
                    <th class="text-right">Value</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Net Income (YTD)</td>
                    <td class="text-right">${{ number_format($netIncome, 2) }}</td>
                </tr>
                <tr>
                    <td>Total Expenses (YTD)</td>
                    <td class="text-right">${{ number_format($expenses, 2) }}</td>
                </tr>
                <tr>
                    <td>Cash & Bank Balance</td>
                    <td class="text-right">${{ number_format($cashBalance, 2) }}</td>
                </tr>
                <tr>
                    <td>Accounts Payable</td>
                    <td class="text-right">${{ number_format($apBalance, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Top Vendor Balances</div>
        <table>
            <thead>
                <tr>
                    <th>Vendor</th>
                    <th class="text-right">Balance</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vendorBalances->take(10) as $vb)
                    <tr>
                        <td>{{ $vb->vendor->name }}</td>
                        <td class="text-right">${{ number_format($vb->open_balance, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" style="text-align: center;">No vendor balances found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Expense Composition (Top 5)</div>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenseByCategory as $expense)
                    <tr>
                        <td>{{ $expense->name }}</td>
                        <td class="text-right">${{ number_format($expense->total, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" style="text-align: center;">No expense data found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>

</html>