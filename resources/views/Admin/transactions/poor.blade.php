<x-app-layout>
    <div class="grid grid-cols-1 md:grid-cols-10 gap-6">
        <div class="md:col-span-2">
            @include('Admin.sidebar.sidebar')
        </div>
        <div class="container md:col-span-8    mx-auto dark:text-white">

            @include('layouts.walfare')
            {{-- Main Content --}}
            <div class="md:col-span-8 dark:bg-gray-800  p-6 shadow-md lg:w-[60%] mx-auto border border-gray-100">
                <h2 class="text-2xl font-bold mb-6 border-b border-gray-700 pb-2">Available Poor Fund:
                    {{$availableAmount}}</h2>



                <form action="{{ route('transactions.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="hidden">
                        <label class="block text-sm font-medium ">Date</label>
                        <input type="date" name="Date"
                            class="mt-1 block w-full dark:bg-gray-700 dark:text-gray-100 border dark:border-gray-600 rounded p-2"
                            value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Mondoli Name</label>
                        <input type="text" name="Mondoli_Name"
                            class="mt-1 block w-full dark:bg-gray-700 dark:text-gray-100 border dark:border-gray-600 rounded p-2"
                            required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Name</label>
                        <input type="text" name="Name"
                            class="mt-1 block w-full dark:bg-gray-700 dark:text-gray-100 border dark:border-gray-600 rounded p-2"
                            required>
                    </div>

                    

                    <div>
                        <label class="block text-sm font-medium">Amount</label>
                        <input type="number" step="0.01" name="Amount"
                            class="mt-1 block w-full dark:bg-gray-700 dark:text-gray-100 border dark:border-gray-600 rounded p-2"
                            required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Cause</label>
                        <select name="Cause"
                            class="mt-1 block w-full dark:bg-gray-700 dark:text-gray-100 border dark:border-gray-600 rounded p-2"
                            required>
                            <option value="Marriage">Marriage</option>
                            <option value="Accident">Accident</option>
                            <option value="Treatment">Treatment</option>
                        </select>
                    </div>


                    <div>
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                            Add Transaction
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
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