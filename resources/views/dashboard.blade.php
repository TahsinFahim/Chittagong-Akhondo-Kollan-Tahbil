<x-app-layout>
    <div class="grid grid-cols-10 min-h-screen">
        <!-- Sidebar -->
        <div class="col-span-2 bg-gray-100 dark:bg-gray-900 border-r border-gray-200 dark:border-gray-700">
            @include('user.sidebar.sidebar')
        </div>

        <!-- Main Content -->
        <div class="col-span-8 bg-gray-50 dark:bg-gray-900 p-6">
            <!-- Stats Cards -->
            <section class="mb-8">
                <div class="container grid grid-cols-1 gap-6 mx-auto sm:grid-cols-2 xl:grid-cols-3">
                    <!-- Total Members -->
                    <div class="p-6 rounded-xl bg-white dark:bg-gray-800 shadow-md border border-gray-100 dark:border-gray-700">
                        <div class="text-center">
                            <div class="flex justify-center mb-3">
                                <div class="w-12 h-12 rounded-full bg-[#009270]/10 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-[#009270]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-3xl font-bold text-gray-800 dark:text-white">{{ \App\Models\Member::count() }}</p>
                            <p class="text-gray-600 dark:text-gray-300 mt-1">Total Members</p>
                        </div>
                    </div>

                    <!-- Total Transactions -->
                    <div class="p-6 rounded-xl bg-white dark:bg-gray-800 shadow-md border border-gray-100 dark:border-gray-700">
                        <div class="text-center">
                            <div class="flex justify-center mb-3">
                                <div class="w-12 h-12 rounded-full bg-[#009270]/10 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-[#009270]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-3xl font-bold text-gray-800 dark:text-white">{{ \App\Models\TransectionProfile::count() }}</p>
                            <p class="text-gray-600 dark:text-gray-300 mt-1">Transactions</p>
                        </div>
                    </div>

                    <!-- Total Nominees -->
                    <div class="p-6 rounded-xl bg-white dark:bg-gray-800 shadow-md border border-gray-100 dark:border-gray-700">
                        <div class="text-center">
                            <div class="flex justify-center mb-3">
                                <div class="w-12 h-12 rounded-full bg-[#009270]/10 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-[#009270]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-3xl font-bold text-gray-800 dark:text-white">{{ \App\Models\Nominee::count() }}</p>
                            <p class="text-gray-600 dark:text-gray-300 mt-1">Total Nominees</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Chart and Table Section -->
            <div class="flex flex-col lg:flex-row gap-6">
                <!-- Chart section -->
                <section class="flex-1 p-6 bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Yearly Transactions</h2>
                    <div class="w-full h-80">
                        <canvas id="transactionsChart"></canvas>
                    </div>
                </section>

                <!-- Table section -->
                <div class="flex-1">
                    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-100 dark:border-gray-700">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-white mb-4">Recent Transactions</h2>
                        @if($Transections->isEmpty())
                            <p class="text-gray-500 dark:text-gray-400 py-4 text-center">No recent transactions found.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead>
                                        <tr class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200 text-sm uppercase">
                                            <th class="py-3 px-4 text-left">Transaction ID</th>
                                            <th class="py-3 px-4 text-left">Member ID</th>
                                            <th class="py-3 px-4 text-left">Debit</th>
                                            <th class="py-3 px-4 text-left">Credit</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-gray-700 dark:text-gray-300">
                                        @foreach($Transections as $withdrawal)
                                        <tr class="border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-750">
                                            <td class="py-3 px-4">{{ $withdrawal->Trans_ID }}</td>
                                            <td class="py-3 px-4">{{ $withdrawal->Member_ID }}</td>
                                            <td class="py-3 px-4">{{ $withdrawal->Debit }}</td>
                                            <td class="py-3 px-4">{{ $withdrawal->Credit }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

    <script>
        // Get the data passed from the controller
        const years = @json($years);
        const counts = @json($counts);

        const ctx = document.getElementById('transactionsChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: years,
                datasets: [{
                    label: 'Yearly Transactions',
                    data: counts,
                    backgroundColor: 'rgba(0, 146, 112, 0.1)',
                    borderColor: '#009270',
                    borderWidth: 3,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#009270',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 7,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#4B5563',
                            font: {
                                size: 14
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1F2937',
                        titleColor: '#F9FAFB',
                        bodyColor: '#F9FAFB',
                        borderColor: '#009270',
                        borderWidth: 1,
                        cornerRadius: 6,
                        displayColors: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            color: '#4B5563',
                            font: {
                                size: 12
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            color: '#4B5563',
                            font: {
                                size: 12
                            },
                            beginAtZero: true
                        }
                    }
                },
                animation: {
                    duration: 1500,
                    easing: 'easeOutQuart'
                }
            }
        });
    </script>
</x-app-layout>