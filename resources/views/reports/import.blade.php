@extends('reports.layout')

@section('title', 'Import Financial Data')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Upload Financial Reports</h2>
        <p class="text-gray-500 mb-8">Select the PDF files to update the system. The dashboard values will be recalculated
            based on these files.</p>

        <form action="{{ route('import') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Profit & Loss -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Profit & Loss (PDF)</label>
                <input type="file" name="pl_file" accept=".pdf" class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-indigo-50 file:text-indigo-700
                                    hover:file:bg-indigo-100
                                " required>
            </div>

            <!-- Balance Sheet -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Balance Sheet (PDF)</label>
                <input type="file" name="bs_file" accept=".pdf" class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-indigo-50 file:text-indigo-700
                                    hover:file:bg-indigo-100
                                " required>
            </div>

            <!-- Vendor Balance Detail -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Vendor Balance Detail (PDF)</label>
                <input type="file" name="vendor_file" accept=".pdf" class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-indigo-50 file:text-indigo-700
                                    hover:file:bg-indigo-100
                                " required>
            </div>

            <div class="pt-4 border-t border-gray-100 mt-6">
                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-lg transition shadow-md hover:shadow-lg flex justify-center items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                        </path>
                    </svg>
                    Process & Import Data
                </button>
            </div>
        </form>
    </div>

    <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-red-100 mt-6">
        <h3 class="text-lg font-bold mb-4 text-red-600 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                </path>
            </svg>
            Reset System Data
        </h3>
        <p class="text-sm text-gray-600 mb-6">
            This action will <strong>permanently delete</strong> all imported financial transactions, report data, and
            vendor balances.
            Use this if you want to start fresh with a completely new set of files.
        </p>

        <form action="{{ route('import.truncate') }}" method="POST"
            onsubmit="return confirm('WARNING: Are you sure you want to truncate ALL database tables? This action cannot be undone and will wipe all imported financial data.');">
            @csrf
            <button type="submit"
                class="w-full bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 font-bold py-3 px-6 rounded-lg transition shadow-sm hover:shadow flex justify-center items-center cursor-pointer">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                    </path>
                </svg>
                Truncate All Database Tables
            </button>
        </form>
    </div>
@endsection