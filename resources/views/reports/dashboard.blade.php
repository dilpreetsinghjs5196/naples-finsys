@extends('reports.layout')

@section('title')
    <div class="flex justify-between items-center">
        <span>Financial Dashboard</span>
        <a href="{{ url('/reports/export/dashboard') }}"
            class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 px-4 rounded-lg flex items-center gap-2 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                </path>
            </svg>
            Export Report
        </a>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card 1: Net Income -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 relative group hover:shadow-md transition">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Net Income (YTD)</h3>
            <p class="mt-2 text-2xl font-bold {{ $netIncome >= 0 ? 'text-gray-800' : 'text-red-500' }}">
                ${{ number_format($netIncome, 2) }}
            </p>
            <div class="absolute top-6 right-6 text-gray-200 group-hover:text-indigo-100 transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
            </div>
        </div>

        <!-- Card 2: Total Expenses -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 relative group hover:shadow-md transition">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total Expenses (YTD)</h3>
            <p class="mt-2 text-2xl font-bold text-gray-800">${{ number_format($expenses, 2) }}</p>
            <div class="absolute top-6 right-6 text-gray-200 group-hover:text-red-100 transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                </svg>
            </div>
        </div>

        <!-- Card 3: Cash -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 relative group hover:shadow-md transition">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Cash & Bank</h3>
            <p class="mt-2 text-2xl font-bold text-emerald-600">${{ number_format($cashBalance, 2) }}</p>
            <div class="absolute top-6 right-6 text-gray-200 group-hover:text-emerald-100 transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a1 1 0 11-2 0 1 1 0 012 0z">
                    </path>
                </svg>
            </div>
        </div>

        <!-- Card 4: AP -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 relative group hover:shadow-md transition">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Accounts Payable</h3>
            <p class="mt-2 text-2xl font-bold text-orange-500">${{ number_format($apBalance, 2) }}</p>
            <div class="absolute top-6 right-6 text-gray-200 group-hover:text-orange-100 transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Revenue Distribution Chart -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold mb-6 text-gray-500 uppercase tracking-wide border-b pb-4">Revenue Distribution</h3>
            <div class="h-64 relative">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Expense Composition Chart -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold mb-6 text-gray-500 uppercase tracking-wide border-b pb-4">Expense Composition</h3>
            <div class="h-64 relative">
                <canvas id="expenseChart"></canvas>
            </div>
        </div>

        <!-- Vendor Pie Chart -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold mb-6 text-gray-500 uppercase tracking-wide border-b pb-4">Top Vendor Balances</h3>
            <div class="h-64 relative">
                <canvas id="vendorChart"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8">
        <!-- Vendor Table -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6 border-b pb-4">
                <h3 class="text-lg font-bold text-gray-800">All Vendor Balances</h3>
                <a href="{{ route('reports.ap-aging') }}"
                    class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-xs font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                            <th class="pb-3 pl-2">Vendor</th>
                            <th class="pb-3 pr-2 text-right">Balance</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($vendorBalances->take(10) as $vb)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-3 pl-2 font-medium text-gray-700">{{ $vb->vendor->name }}</td>
                                <td class="py-3 pr-2 text-right text-gray-600 font-mono">
                                    ${{ number_format($vb->open_balance, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="py-6 text-center text-gray-400 italic">No vendor balances found. Import
                                    data to see results.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Revenue Chart (P&L)
        const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
        const netIncome = {{ $netIncome }};
        const totalExpenses = {{ $expenses }};
        const totalIncome = netIncome + totalExpenses;

        let revLabels = [];
        let revData = [];
        let revColors = [];

        if (netIncome >= 0) {
            revLabels = ['Expenses', 'Net Profit'];
            revData = [totalExpenses, netIncome];
            revColors = ['#F43F5E', '#10B981']; // Rose-500, Emerald-500
        } else {
            revLabels = ['Income', 'Net Loss'];
            revData = [totalIncome, Math.abs(netIncome)];
            revColors = ['#6366F1', '#EF4444']; // Indigo-500, Red-500
        }

        new Chart(ctxRevenue, {
            type: 'doughnut',
            data: {
                labels: revLabels,
                datasets: [{
                    data: revData,
                    backgroundColor: revColors,
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                let label = context.label || '';
                                if (label) { label += ': '; }
                                if (context.parsed !== null) {
                                    label += new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(context.parsed);
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });

        // Expense Composition Chart
        const ctx = document.getElementById('expenseChart').getContext('2d');
        const chartData = @json($expenseByCategory);

        if (chartData.length > 0) {
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: chartData.map(d => d.name),
                    datasets: [{
                        data: chartData.map(d => d.total),
                        backgroundColor: ['#4F46E5', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6'],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 20 }
                        }
                    }
                }
            });
        } else {
            // Render a placeholder or empty chart text
            ctx.font = "14px Inter";
            ctx.fillStyle = "#9CA3AF";
            ctx.textAlign = "center";
            ctx.fillText("No Expense Data", ctx.canvas.width / 2, ctx.canvas.height / 2);
        }

        // Vendor Chart
        const ctxVendor = document.getElementById('vendorChart').getContext('2d');
        const vendorData = @json($vendorChartData);

        if (vendorData.length > 0) {
            new Chart(ctxVendor, {
                type: 'doughnut',
                data: {
                    labels: vendorData.map(d => d.name),
                    datasets: [{
                        data: vendorData.map(d => d.balance),
                        backgroundColor: ['#3B82F6', '#8B5CF6', '#EC4899', '#F97316', '#10B981'],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 20 }
                        }
                    }
                }
            });
        } else {
            ctxVendor.font = "14px Inter";
            ctxVendor.fillStyle = "#9CA3AF";
            ctxVendor.textAlign = "center";
            ctxVendor.fillText("No Vendor Data", ctxVendor.canvas.width / 2, ctxVendor.canvas.height / 2);
        }
    </script>
@endsection