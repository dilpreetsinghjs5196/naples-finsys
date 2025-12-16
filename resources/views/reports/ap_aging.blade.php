@extends('reports.layout')

@section('title', 'A/P Aging')

@section('content')
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h2 class="text-xl font-bold mb-4">Vendor Balances</h2>
        <table class="w-full text-left">
            <thead>
                <tr class="border-b">
                    <th class="py-2">Vendor</th>
                    <th class="py-2 text-right">Current Balance</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vendors as $vendor)
                    <tr class="border-b last:border-0 hover:bg-gray-50">
                        <td class="py-3 font-medium">{{ $vendor->vendor->name }}</td>
                        <td class="py-3 text-right font-mono">{{ number_format($vendor->open_balance, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="py-4 text-center text-gray-400">No vendors found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection