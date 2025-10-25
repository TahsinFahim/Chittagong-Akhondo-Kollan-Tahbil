<x-app-layout>
    <div class="grid grid-cols-1 md:grid-cols-10 gap-6">
        <div class="md:col-span-2">
            @include('Admin.sidebar.sidebar')
        </div>
        <div class="container md:col-span-8 dark:text-white">
            @include('layouts.benifit_tab')
            <div class="w-full md:w-[80%] lg:w-[60%] mx-auto border border-gray-200 rounded-lg py-6 px-4 md:px-8 lg:px-12 bg-white dark:bg-gray-900 shadow-sm">
                <h2 class="text-2xl font-bold text-center mb-6 text-green-800 dark:text-white">Benefit Calculation</h2>

              

                <form action="{{ route('specialAccounts.store') }}" method="POST" id="benefitForm">
                    @csrf

                    <div class="space-y-4">
                        <!-- Basic Information Section -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label class="block text-gray-700 dark:text-gray-300 mb-1">Previous Total Remaining Benefit</label>
                                <input type="number" name="Previous_Total_Benifit" step="1" min="0" value="{{ $total_remaining_benefit }}"
                                    class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    required>
                            </div>

                            <div class="mb-4 ">
                                <label class="block text-gray-700 dark:text-gray-300 mb-1">Current Year Useable Benefit</label>
                                <input type="number" name="Current_Year_Useable_Benefit" step="1" min="2000" max="2100"
                                    class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                    required>
                            </div>
                        </div>

                        <!-- Benefit Input -->
                        <div class="mb-6">
                            <label class="block text-gray-700 dark:text-gray-300 mb-1">Total Benefit</label>
                            <input type="number" name="Benifit" id="Benifit" step="1" min="0"
                                class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                required>
                        </div>

                        <!-- Distribution Section -->
                        <div class="space-y-4 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <div class="mb-4">
                                <label class="block text-gray-700 dark:text-gray-300 mb-1">Education Fund (20%)</label>
                                <input type="number" name="Education_Fund" id="Education_Fund" step="1" min="0"
                                    class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded bg-gray-100 dark:bg-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                    required readonly>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 dark:text-gray-300 mb-1">Development Fund (15%)</label>
                                <input type="number" name="Development_Fund" id="Development_Fund" step="1" min="0"
                                    class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded bg-gray-100 dark:bg-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                    required readonly>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 dark:text-gray-300 mb-1">Poor Fund (15%)</label>
                                <input type="number" name="Poor_Fund" id="Poor_Fund" step="1" min="0"
                                    class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded bg-gray-100 dark:bg-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                    required readonly>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 dark:text-gray-300 mb-1">Ctg Tem Fund (50%)</label>
                                <input type="number" name="Ctg_Tem_Fund" id="Ctg_Tem_Fund" step="1" min="0"
                                    class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded bg-gray-100 dark:bg-gray-600 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                    required readonly>
                            </div>
                        </div>

                        <!-- Buttons Section -->
                        <div class="flex flex-col sm:flex-row gap-4 mt-6">
                            <button type="button" id="calculateBtn"
                                class="flex-1 bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded transition-colors">
                                Calculate Distribution
                            </button>
                            <button type="submit" 
                                class="flex-1 bg-[#009270] hover:bg-blue-700 text-white font-medium py-2 px-4 rounded transition-colors">
                                Insert
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
       document.addEventListener('DOMContentLoaded', function() {
        const calculateBtn = document.getElementById('calculateBtn');
        const benefitInput = document.getElementById('Benifit');
        const previousBenefitInput = document.querySelector('[name="Previous_Total_Benifit"]');
        const currentYearBenefitInput = document.querySelector('[name="Current_Year_Useable_Benefit"]');

        // Function to auto update total benefit
        function updateTotalBenefit() {
            const previous = parseFloat(previousBenefitInput.value) || 0;
            const current = parseFloat(currentYearBenefitInput.value) || 0;
            const total = previous + current;
            benefitInput.value = total;
        }

        // When either input changes, update the total
        previousBenefitInput.addEventListener('input', updateTotalBenefit);
        currentYearBenefitInput.addEventListener('input', updateTotalBenefit);

        // Calculate distribution
        calculateBtn.addEventListener('click', function() {
            const benefitAmount = parseFloat(benefitInput.value);

            if (isNaN(benefitAmount)) {
                alert('Please enter a valid benefit amount');
                return;
            }

            const educationFund = Math.round(benefitAmount * 0.20);
            const developmentFund = Math.round(benefitAmount * 0.15);
            const poorFund = Math.round(benefitAmount * 0.15);
            const ctgTemFund = Math.round(benefitAmount * 0.50);

            document.getElementById('Education_Fund').value = educationFund;
            document.getElementById('Development_Fund').value = developmentFund;
            document.getElementById('Poor_Fund').value = poorFund;
            document.getElementById('Ctg_Tem_Fund').value = ctgTemFund;
        });

        // Auto calculate funds when Benifit changes
        benefitInput.addEventListener('blur', function() {
            if (this.value && !isNaN(this.value)) {
                calculateBtn.click();
            }
        });
    });

          @if(session('success'))
                Toastify({
                    text: "{{ session('success') }}",
                    duration: 3000,
                    close: true,
                    gravity: "top", // Position: top or bottom
                    position: "right", // Position: left, center, or right
                    backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                }).showToast();
            @elseif(session('error'))
                Toastify({
                    text: "{{ session('error') }}",
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
                }).showToast();
            @endif
       
    </script>
</x-app-layout>