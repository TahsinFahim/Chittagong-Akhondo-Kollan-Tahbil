<x-app-layout>
    <div class="grid grid-cols-1 md:grid-cols-10 gap-6">
        <div class="md:col-span-2">
            @include('Admin.sidebar.sidebar')
        </div>
        <div class="container md:col-span-8 w-[60%] mx-auto dark:text-white">
            <div class="shadow-2xl p-8 mt-8 border">
                <h2 class="text-lg font-bold text-green-800 mb-4">Edit Transaction</h2>
                <form id="transactionForm" action="{{ route('transaction.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Transaction ID -->
                    <div class="mb-4">
                        <label for="transaction_id" class="block text-sm font-medium">Transaction ID</label>
                        <input type="text" name="transaction_id" id="transaction_id" list="transactionList"
                            class="form-control dark:bg-gray-800 border-gray-300 rounded-md shadow-sm w-full"
                            placeholder="Select or enter Transaction ID" required>
                        <datalist id="transactionList">
                            @foreach($transections as $transection)
                            <option value="{{ $transection->Trans_ID }}">{{ $transection->Trans_ID }}</option>
                            @endforeach
                        </datalist>
                    </div>

                    <!-- Display current values -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Current Debit</label>
                        <input type="number" id="current_debit" class="form-control dark:bg-gray-800 border-gray-300 rounded-md shadow-sm w-full" readonly>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Current Credit</label>
                        <input type="number" id="current_credit" class="form-control dark:bg-gray-800 border-gray-300 rounded-md shadow-sm w-full" readonly>
                    </div>

                    <div class="flex items-center space-x-6 mt-6">
                        <label class="flex items-center space-x-2 bg-gray-100 dark:bg-gray-800 p-3 rounded-lg shadow-md cursor-pointer hover:bg-gray-200 dark:hover:bg-gray-700 transition duration-300">
                            <input type="radio" name="transactionType" value="debit" class="hidden peer">
                            <span class="w-4 h-4 border-2 border-gray-400 rounded-full peer-checked:bg-[#009270] peer-checked:border-blue-500 transition"></span>
                            <span class="text-gray-700 dark:text-gray-300 font-medium">Debit</span>
                        </label>
                        <label class="flex items-center space-x-2 bg-gray-100 dark:bg-gray-800 p-3 rounded-lg shadow-md cursor-pointer hover:bg-gray-200 dark:hover:bg-gray-700 transition duration-300">
                            <input type="radio" name="transactionType" value="credit" class="hidden peer" checked>
                            <span class="w-4 h-4 border-2 border-gray-400 rounded-full peer-checked:bg-[#009270] peer-checked:border-blue-500 transition"></span>
                            <span class="text-gray-700 dark:text-gray-300 font-medium">Credit</span>
                        </label>
                    </div>

                    <div class="mb-4">
                        <label for="adjustment_amount" class="block text-sm font-medium">Adjustment Amount</label>
                        <input type="number" name="adjustment_amount" id="adjustment_amount"
                            class="form-control dark:bg-gray-800 border-gray-300 rounded-md shadow-sm w-full"
                            placeholder="Enter Adjustment Amount" required>
                    </div>

                    <!-- Will show the resulting values -->
                    <div class="mb-4 p-4 bg-gray-100 dark:bg-gray-800 rounded-lg">
                        <h3 class="font-medium mb-2">Resulting Values:</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium">New Debit</label>
                                <div id="resulting_debit" class="font-bold">0.00</div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium">New Credit</label>
                                <div id="resulting_credit" class="font-bold">0.00</div>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden fields for final values -->
                    <input type="hidden" name="new_debit" id="new_debit">
                    <input type="hidden" name="new_credit" id="new_credit">

                    <button type="submit" class="bg-[#009270] text-white px-4 py-2 rounded-md">Update Transaction</button>
                </form>
            </div>
        </div>
    </div>

    <script>
    const transactions = @json($transections);

    document.addEventListener('DOMContentLoaded', () => {
        const transactionIdInput = document.getElementById('transaction_id');
        const currentDebitInput = document.getElementById('current_debit');
        const currentCreditInput = document.getElementById('current_credit');
        const adjustmentAmountInput = document.getElementById('adjustment_amount');
        const transactionTypeRadios = document.querySelectorAll('input[name="transactionType"]');
        const resultingDebitDiv = document.getElementById('resulting_debit');
        const resultingCreditDiv = document.getElementById('resulting_credit');
        const newDebitInput = document.getElementById('new_debit');
        const newCreditInput = document.getElementById('new_credit');
        const form = document.getElementById('transactionForm');

        let originalDebit = 0;
        let originalCredit = 0;

        // Set credit as default selected
        document.querySelector('input[name="transactionType"][value="credit"]').checked = true;

        transactionIdInput.addEventListener('input', () => {
            const selectedTransaction = transactions.find(
                transaction => transaction.Trans_ID == transactionIdInput.value
            );

            if (selectedTransaction) {
                originalDebit = parseFloat(selectedTransaction.Debit) || 0;
                originalCredit = parseFloat(selectedTransaction.Credit) || 0;
                
                currentDebitInput.value = originalDebit.toFixed(2);
                currentCreditInput.value = originalCredit.toFixed(2);
                
                calculateResultingValues();
            } else {
                originalDebit = 0;
                originalCredit = 0;
                currentDebitInput.value = '';
                currentCreditInput.value = '';
                resultingDebitDiv.textContent = '0.00';
                resultingCreditDiv.textContent = '0.00';
            }
        });

        adjustmentAmountInput.addEventListener('input', calculateResultingValues);
        transactionTypeRadios.forEach(radio => {
            radio.addEventListener('change', calculateResultingValues);
        });

        function calculateResultingValues() {
            const adjustmentAmount = parseFloat(adjustmentAmountInput.value) || 0;
            const selectedType = document.querySelector('input[name="transactionType"]:checked')?.value;

            if (!selectedType) return;

            let newDebit = originalDebit;
            let newCredit = originalCredit;

            if (selectedType === 'debit') {
                // For debit: first reduce from credit, then add remaining to debit
                if (adjustmentAmount <= originalCredit) {
                    newCredit = originalCredit - adjustmentAmount;
                    newDebit = originalDebit;
                } else {
                    newCredit = 0;
                    newDebit = originalDebit + (adjustmentAmount - originalCredit);
                }
            } else if (selectedType === 'credit') {
                // For credit: first reduce from debit, then add remaining to credit
                if (adjustmentAmount <= originalDebit) {
                    newDebit = originalDebit - adjustmentAmount;
                    newCredit = originalCredit;
                } else {
                    newDebit = 0;
                    newCredit = originalCredit + (adjustmentAmount - originalDebit);
                }
            }

            // Update display
            resultingDebitDiv.textContent = newDebit.toFixed(2);
            resultingCreditDiv.textContent = newCredit.toFixed(2);
            
            // Update hidden fields
            newDebitInput.value = newDebit;
            newCreditInput.value = newCredit;
        }

        form.addEventListener('submit', function(e) {
            const selectedType = document.querySelector('input[name="transactionType"]:checked');
            if (!selectedType) {
                e.preventDefault();
                alert('Please select either Debit or Credit');
                return;
            }
            
            const adjustmentAmount = parseFloat(adjustmentAmountInput.value) || 0;
            if (adjustmentAmount <= 0) {
                e.preventDefault();
                alert('Adjustment amount must be greater than 0');
                return;
            }
        });
    });
    </script>
</x-app-layout>