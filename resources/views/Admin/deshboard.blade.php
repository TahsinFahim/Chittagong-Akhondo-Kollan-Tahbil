<x-app-layout>
    <div class="lg:grid grid-cols-10">
        <!-- Sidebar Section -->
        <div class="col-span-2 bg-gray-100 dark:bg-gray-900">
            @include('Admin.sidebar.sidebar')
        </div>

        <!-- Main Section -->
        <div class="col-span-8">
            <!-- Stats Section -->
            <section class="p-6 my-6 bg-gray-200 dark:bg-gray-800 text-gray-800 dark:text-gray-100">
                <div class="container grid grid-cols-1 gap-6 mx-auto sm:grid-cols-2 xl:grid-cols-3">
                    
                    <!-- Total User -->
                    <div class="p-4 space-x-4 rounded-lg md:space-x-6 bg-slate-300 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
                        <div class="text-center">
                            <p class="text-3xl font-semibold leading-none text-[#009270]">{{ \App\Models\User::count() }}</p>
                            <p class="capitalize">Total User</p>
                        </div>
                    </div>

                    <!-- Total Member -->
                    <div class="p-4 space-x-4 rounded-lg md:space-x-6 bg-slate-300 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
                        <div class="text-center">
                            <p class="text-3xl font-semibold leading-none text-[#009270]">{{ \App\Models\Member::count() }}</p>
                            <p class="capitalize">Total Member</p>
                        </div>
                    </div>

                    <!-- Total Transactions -->
                    <div class="p-4 space-x-4 bg-slate-300 rounded-lg md:space-x-6 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
                        <div class="flex flex-col items-center justify-center align-middle">
                            <p class="text-3xl font-semibold leading-none text-[#009270]">{{ \App\Models\TransectionProfile::count() }}</p>
                            <p class="capitalize">Transactions</p>
                        </div>
                    </div>

                    <!-- Total Nominees -->
                    <div class="p-4 space-x-4 bg-slate-300 rounded-lg md:space-x-6 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
                        <div class="flex flex-col items-center justify-center align-middle">
                            <p class="text-3xl font-semibold leading-none text-[#009270]">{{ \App\Models\Nominee::count() }}</p>
                            <p class="capitalize">Total Nominees</p>
                        </div>
                    </div>

                    <!-- Total Bank Account -->
                    <div class="p-4 space-x-4 bg-slate-300 rounded-lg md:space-x-6 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
                        <div class="flex flex-col items-center justify-center align-middle">
                            <p class="text-3xl font-semibold leading-none text-[#009270]">{{ \App\Models\BankInfo::count() }}</p>
                            <p class="capitalize">Total Bank Account</p>
                        </div>
                    </div>

                    <!-- Total Bank Transactions -->
                    <div class="p-4 space-x-4 bg-slate-300 rounded-lg md:space-x-6 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
                        <div class="flex flex-col items-center justify-center align-middle">
                            <p class="text-3xl font-semibold leading-none text-[#009270]">{{ \App\Models\BankTransactionProfile::count() }}</p>
                            <p class="capitalize">Total Bank Transaction</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Flex wrapper for chart and table -->
            <div class="lg:flex mt-10 w-full space-x-4 my-6">
                <!-- Chart Section -->
                <section class="flex-1 p-6 bg-gray-200 dark:bg-gray-800 text-gray-800 dark:text-gray-100 rounded-lg shadow-md">
                    <div class="w-full mx-auto">
                        <canvas id="transactionsChart" width="400" height="400"></canvas>
                    </div>
                </section>

                <!-- Recent Transactions Table -->
                <div class="flex-1 mr-5">
                    @if($Transections->isEmpty())
                        <p class="text-gray-500 dark:text-gray-400">No Recent transactions found.</p>
                    @else
                        <table class="bg-white dark:bg-gray-900 rounded-lg shadow-md w-full">
                            <thead>
                                <tr class="bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-200 uppercase text-sm leading-normal">
                                    <h2 class="text-lg dark:text-white text-center font-semibold dark:bg-gray-700 border-b">
                                        Recent Transactions
                                    </h2>
                                    <th class="py-3 px-6 text-left">Transaction Id</th>
                                    <th class="py-3 px-6 text-left">Member ID</th>
                                    <th class="py-3 px-6 text-left">Debit</th>
                                    <th class="py-3 px-6 text-left">Credit</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600 dark:text-gray-300 text-sm font-light">
                                @foreach($Transections as $withdrawal)
                                <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-800">
                                    <td class="py-3 px-6 text-left">{{ $withdrawal->Trans_ID }}</td>
                                    <td class="py-3 px-6 text-left">{{ $withdrawal->Member_ID }}</td>
                                    <td class="py-3 px-6 text-left">{{ $withdrawal->Debit }}</td>
                                    <td class="py-3 px-6 text-left">{{ $withdrawal->Credit }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js and Plugin -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

    <script>
        // Chart Data from Controller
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
                    backgroundColor: 'rgba(0, 146, 112, 0.2)', // Light PK color fill
                    borderColor: '#009270', // Primary PK color
                    borderWidth: 2,
                    tension: 0.4,
                    pointRadius: 6,
                    pointBackgroundColor: '#009270', // PK color for points
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    datalabels: {
                        formatter: (value) => value,
                        color: '#fff',
                        font: {
                            weight: 'bold',
                            size: 16
                        }
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Year',
                            font: {
                                size: 20,
                                weight: 'bold'
                            },
                            color: '#2C3E50'
                        },
                        ticks: {
                            font: {
                                size: 16
                            },
                            color: '#7F8C8D'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Transactions Count',
                            font: {
                                size: 20,
                                weight: 'bold'
                            },
                            color: '#2C3E50'
                        },
                        ticks: {
                            font: {
                                size: 16
                            },
                            color: '#7F8C8D',
                            beginAtZero: true
                        }
                    }
                },
                layout: {
                    padding: {
                        left: 30,
                        right: 30,
                        top: 30,
                        bottom: 30
                    }
                },
                animation: {
                    duration: 1500,
                    easing: 'easeInOutQuad'
                }
            }
        });
    </script>
</x-app-layout>
