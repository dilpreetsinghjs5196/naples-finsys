@extends('reports.layout')

@section('title', 'Profit & Loss')

@section('content')
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 print:border-0 print:shadow-none">

        <!-- Header / Date Filter -->
        <div class="flex justify-between items-center mb-8 print:hidden">
            <h2 class="text-xl font-bold text-gray-800">Statement of Activity</h2>
            <form action="{{ route('reports.pl') }}" method="GET" class="flex items-center gap-2">
                <input type="date" name="start" value="{{ $start }}"
                    class="text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <span class="text-gray-400">to</span>
                <input type="date" name="end" value="{{ $end }}"
                    class="text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 px-3 rounded-md transition">Filter</button>
            </form>
        </div>

        <!-- Printable Header -->
        <div class="hidden print:block text-center mb-8">
            <h1 class="text-2xl font-bold uppercase tracking-wide text-gray-900">Profit & Loss</h1>
            <p class="text-gray-500">{{ \Carbon\Carbon::parse($start)->format('F d, Y') }} -
                {{ \Carbon\Carbon::parse($end)->format('F d, Y') }}</p>
        </div>

        @if($totalIncome == 0 && $totalExpenses == 0)
            <div class="text-center py-20 text-gray-400">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                <p class="text-lg">No financial activity found for this period.</p>
                <p class="text-sm mt-2">Try adjusting the date range or import new data.</p>
            </div>
        @else

            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 uppercase tracking-wider text-xs text-gray-500 font-semibold border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3">Account</th>
                        <th class="px-4 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">

                    <!-- INCOME SECTION -->
                    <tr class="bg-indigo-50/50">
                        <td colspan="2" class="px-4 py-3 font-bold text-indigo-900 uppercase text-xs tracking-wide">Income</td>
                    </tr>
                    @foreach($incomes as $name => $amount)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-2 text-gray-700 pl-8">{{ $name }}</td>
                            <td class="px-4 py-2 text-right font-medium text-gray-900">${{ number_format($amount, 2) }}</td>
                        </tr>
                    @endforeach
                    <tr class="font-bold bg-gray-50 border-t border-gray-200">
                        <td class="px-4 py-3 text-gray-900 pl-8">Total Income</td>
                        <td class="px-4 py-3 text-right text-indigo-700 text-base">${{ number_format($totalIncome, 2) }}</td>
                    </tr>

                    <!-- EXPENSES SECTION -->
                    <tr class="bg-rose-50/50">
                        <td colspan="2" class="px-4 py-3 font-bold text-rose-900 uppercase text-xs tracking-wide mt-4">Expenses
                        </td>
                    </tr>
                    @foreach($expenses as $name => $amount)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-2 text-gray-700 pl-8">{{ $name }}</td>
                            <td class="px-4 py-2 text-right font-medium text-gray-900">${{ number_format($amount, 2) }}</td>
                        </tr>
                    @endforeach
                    <tr class="font-bold bg-gray-50 border-t border-gray-200">
                        <td class="px-4 py-3 text-gray-900 pl-8">Total Expenses</td>
                        <td class="px-4 py-3 text-right text-rose-700 text-base">${{ number_format($totalExpenses, 2) }}</td>
                    </tr>

                    <!-- NET INCOME -->
                    <tr class="bg-gray-900 text-white font-bold text-lg border-t-2 border-gray-300">
                        <td class="px-4 py-4 uppercase tracking-wide">Net Income</td>
                        <td class="px-4 py-4 text-right {{ $netIncome >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                            ${{ number_format($netIncome, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>

        @endif
    </div>
@endsection