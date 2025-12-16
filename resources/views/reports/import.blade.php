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
@endsection