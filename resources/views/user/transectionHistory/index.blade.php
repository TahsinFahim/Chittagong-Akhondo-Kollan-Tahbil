<x-app-layout>
    <div class="grid grid-cols-10 border dark:border-gray-700 min-h-screen">
        <!-- Sidebar -->
        <div class="col-span-2 bg-gray-100 dark:bg-gray-900 ">
            @include('user.sidebar.sidebar')
        </div>

        <!-- Main Content -->
        <div class="col-span-8 bg-white dark:bg-gray-800 p-6">
            @include('layouts.viewTransectionTab')

            <!-- Page Title -->
            <h1 class="text-center mb-6 font-extrabold text-3xl text-green-800 dark:text-gray-100">
                Transaction History
            </h1>

            <!-- Date Range Input Form -->
            <form method="GET" action="{{ route('transaction-history.create') }}" id="transaction-form" class="mb-8">
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <label for="start_date" class="text-lg font-medium dark:text-gray-200">
                        From:
                    </label>
                    <input 
                        type="date" 
                        id="start_date" 
                        name="start_date" 
                        class="form-control border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-4 focus:ring-2 focus:ring-blue-500 focus:outline-none text-gray-800 dark:text-gray-200 bg-white dark:bg-gray-700" 
                        value="{{ $startDate }}" 
                    >
                    
                    <label for="end_date" class="text-lg font-medium dark:text-gray-200 ml-4">
                        To:
                    </label>
                    <input 
                        type="date" 
                        id="end_date" 
                        name="end_date" 
                        class="form-control border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-4 focus:ring-2 focus:ring-blue-500 focus:outline-none text-gray-800 dark:text-gray-200 bg-white dark:bg-gray-700" 
                        value="{{ $endDate }}" 
                    >
                    
                    <button type="submit" class="ml-4 bg-[#009270] hover:bg-blue-600 text-white font-medium py-2 px-6 rounded-lg transition duration-200">
                        Filter
                    </button>
                </div>
            </form>

            <!-- Transactions Section -->
            @if(isset($transactions) && count($transactions) > 0)
                <h2 class="text-center text-2xl font-semibold dark:text-gray-300 mb-4">
                    Transactions from {{ $startDate }} to {{ $endDate }}
                </h2>

                <!-- Transactions Table -->
                <div class="overflow-x-auto rounded-lg shadow-lg border border-gray-300 dark:border-gray-700">
                    <table id="example" class="min-w-full bg-white dark:bg-gray-800">
                        <thead class="bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                            <tr>
                                <th class="py-3 px-6 text-left">Member ID</th>
                                <th class="py-3 px-6 text-left">User ID</th>
                                <th class="py-3 px-6 text-left">Date</th>
                                <th class="py-3 px-6 text-right">Debit</th>
                                <th class="py-3 px-6 text-right">Credit</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($transactions as $transaction)
                                <tr class="hover:bg-gray-100 dark:hover:bg-gray-600 transition duration-150 ease-in-out dark:text-gray-50">
                                    <td class="py-3 px-6">{{ $transaction->Member_ID }}</td>
                                    <td class="py-3 px-6">{{ $transaction->User_ID }}</td>
                                    <td class="py-3 px-6">{{ $transaction->Date }}</td>
                                    <td class="py-3 px-6 text-right">{{ $transaction->Debit ?? 'N/A' }}</td>
                                    <td class="py-3 px-6 text-right">{{ $transaction->Credit ?? 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- No Transactions Found -->
                <p class="mt-8 text-center text-lg text-gray-700 dark:text-gray-300">
                    No transactions found between {{ $startDate }} and {{ $endDate }}.
                </p>
            @endif
        </div>
    </div>

    <script>
        // Add client-side validation to ensure end date is not before start date
        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const form = document.getElementById('transaction-form');
            
            // Validate dates before form submission
            form.addEventListener('submit', function(e) {
                if (startDateInput.value && endDateInput.value && endDateInput.value < startDateInput.value) {
                    e.preventDefault();
                    alert('End date cannot be before start date.');
                    endDateInput.value = startDateInput.value;
                }
            });
            
            // Automatically update end date if start date is changed to a later date
            startDateInput.addEventListener('change', function() {
                if (endDateInput.value < startDateInput.value) {
                    endDateInput.value = startDateInput.value;
                }
            });
        });
    </script>
</x-app-layout>