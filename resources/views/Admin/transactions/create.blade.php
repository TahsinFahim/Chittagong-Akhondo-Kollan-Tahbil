<x-app-layout>
    <div class="grid grid-cols-1 md:grid-cols-10 gap-6">
        <!-- Sidebar -->
        <div class="md:col-span-2">
            @include('Admin.sidebar.sidebar')
        </div>

        <!-- Main Content -->
        <div class="md:col-span-8 container mx-auto text-gray-900 dark:text-white">

            <!-- Tab Navigation -->
            @include('layouts.walfare')

            <!-- Education Fund Form Card -->
            <div class="md:col-span-8 bg-white dark:bg-gray-800 p-6 shadow-md lg:w-[60%] mx-auto border border-gray-200 dark:border-gray-700 rounded-md">
                <h2 class="text-2xl font-bold mb-6 border-b border-gray-300 dark:border-gray-700 pb-2">
                    Available Education Fund: <span class="text-green-600 dark:text-green-400">{{ $availableAmount }}</span>
                </h2>

                <!-- Transaction Form -->
                <form action="{{ route('transactions.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Hidden Date Field -->
                    <div class="hidden">
                        <label class="block text-sm font-medium">Date</label>
                        <input type="date" name="Date"
                            class="mt-1 block w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600 rounded p-2"
                            value="{{ date('Y-m-d') }}" required>
                    </div>

                    <!-- Mondoli Name -->
                    <div>
                        <label class="block text-sm font-medium">Mondoli Name</label>
                        <input type="text" name="Mondoli_Name"
                            class="mt-1 block w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600 rounded p-2"
                            required>
                    </div>

                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium">Name</label>
                        <input type="text" name="Name"
                            class="mt-1 block w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600 rounded p-2"
                            required>
                    </div>

                    <!-- Class -->
                    <div>
                        <label class="block text-sm font-medium">Class</label>
                        <input type="text" name="Class"
                            class="mt-1 block w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600 rounded p-2"
                            required>
                    </div>

                    <!-- Amount -->
                    <div>
                        <label class="block text-sm font-medium">Amount</label>
                        <input type="number" step="0.01" name="Amount"
                            class="mt-1 block w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600 rounded p-2"
                            required>
                    </div>

                    <!-- Cause -->
                    <div>
                        <label class="block text-sm font-medium">Cause</label>
                        <select name="Cause"
                            class="mt-1 block w-full bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-100 border border-gray-300 dark:border-gray-600 rounded p-2"
                            required>
                            <option value="Scholarship">Scholarship</option>
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition">
                            Add Transaction
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

<!-- Toastify Notifications -->
<script>
@if(session('success'))
Toastify({
    text: "{{ session('success') }}",
    duration: 3000,
    close: true,
    gravity: "top",
    position: "right",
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
