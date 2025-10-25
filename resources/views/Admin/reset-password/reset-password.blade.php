<x-app-layout>
    <div class="grid grid-cols-1 md:grid-cols-10 gap-6">
        <div class="md:col-span-2">
            @include('Admin.sidebar.sidebar')
        </div>
        <div class="md:col-span-8 w-[90%] mx-auto">
            <div class="dark:bg-gray-900 p-8 border mt-10 rounded-lg shadow-md w-full">
                <h1 class="text-2xl font-semibold text-green-800 text-center mb-6">User Password Management</h1>

                <!-- Success/Error Messages -->
                @if (session('success'))
                <div class="bg-green-500 text-white p-3 mb-4 rounded">
                    {{ session('success') }}
                </div>
                @endif
                
                @if (session('error'))
                <div class="bg-red-500 text-white p-3 mb-4 rounded">
                    {{ session('error') }}
                </div>
                @endif

                <!-- Users Table -->
                <div class="overflow-x-auto">
                    <table id="example" class="min-w-full dark:bg-gray-800 text-gray-900 rounded-lg overflow-hidden">
                        <thead class="dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Username</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Role</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @foreach ($users as $user)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $user->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $user->UserName }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $user->Name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $user->Role }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <form action="{{ route('users.resetPassword') }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="user_id" value="{{ $user->id }}">
                                        <button type="submit" 
                                            class="px-4 py-2 bg-[#009270] text-white rounded hover:bg-blue-700 transition"
                                            onclick="return confirm('Are you sure you want to reset password for {{ $user->UserName }} to 12345678?')">
                                            Reset Password
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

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
</x-app-layout>