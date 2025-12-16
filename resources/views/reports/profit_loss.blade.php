@extends('reports.layout')

@section('title', 'Profit & Loss')

@section('content')
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold">Statement of Activity</h2>
            <div class="text-sm text-gray-500">
                {{ $start }} to {{ $end }}
            </div>
        </div>

        <div class="text-center text-gray-400 py-12">
            @if(count($data) > 0)
                <!-- Render P&L Table here -->
                <table class="w-full text-left">
                    <!-- Implementation avoided for brevity, use Dashboard for main demo -->
                    <tr>
                        <td>Coming soon...</td>
                    </tr>
                </table>
            @else
                No data available for this period.
            @endif
        </div>
    </div>
@endsection