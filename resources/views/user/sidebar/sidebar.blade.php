<div class="flex flex-col h-screen p-4 bg-gray-100 dark:bg-gray-800 border-r border-gray-300 dark:border-gray-700 shadow-lg font-inter">
    <div class="space-y-5">
        <!-- Header -->
        <div class="flex items-center justify-between  border-b border-gray-100 dark:border-gray-700">
            <h2 class="text-xl font-bold text-[#009270] dark:text-white">Dashboard</h2>
            <div class="flex justify-center items-center">
                @include('user.theme.theme')
            </div>
        </div>
<hr class="text-[#009270]">
        <!-- Search Bar -->
        <div class="relative mb-4">
            <form action="/search" method="GET" class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <button type="submit" class="p-2 focus:outline-none focus:ring-2 focus:ring-[#009270] rounded-full">
                        <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 512 512">
                            <path d="M479.6,399.716l-81.084-81.084-62.368-25.767A175.014,175.014,0,0,0,368,192c0-97.047-78.953-176-176-176S16,94.953,16,192,94.953,368,192,368a175.034,175.034,0,0,0,101.619-32.377l25.7,62.2L400.4,478.911a56,56,0,1,0,79.2-79.195ZM48,192c0-79.4,64.6-144,144-144s144,64.6,144,144S271.4,336,192,336,48,271.4,48,192ZM456.971,456.284a24.028,24.028,0,0,1-33.942,0l-76.572-76.572-23.894-57.835L380.4,345.771l76.573,76.572A24.028,24.028,0,0,1,456.971,456.284Z"></path>
                        </svg>
                    </button>
                </span>
                <input type="search" id="searchInput" placeholder="Search..."
                    class="w-full py-3 pl-10 pr-4 text-sm bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg outline-none ring-2 ring-[#009270] dark:text-gray-200 placeholder-gray-500 dark:placeholder-gray-400 transition-colors">
            </form>
        </div>

        <!-- Navigation Menu -->
        <div class="flex-1">
            <ul id="navbar" class="space-y-1">
                <!-- Home -->
                <li class="rounded-lg transition-colors hover:bg-[#009270]/10">
                    <a href="/user/dashboard" class="block">
                        <button class="flex items-center w-full p-3 space-x-3 rounded-md transition-colors {{ request()->is('dashboard') ? 'text-[#009270] bg-[#009270]/10' : 'text-gray-700 dark:text-gray-300 hover:text-[#009270]' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="w-5 h-5 fill-current">
                                <path d="M469.666,216.45,271.078,33.749a34,34,0,0,0-47.062.98L41.373,217.373,32,226.745V496H208V328h96V496H480V225.958ZM248.038,56.771c.282,0,.108.061-.013.18C247.9,56.832,247.756,56.771,248.038,56.771ZM448,464H336V328a32,32,0,0,0-32-32H208a32,32,0,0,0-32,32V464H64V240L248.038,57.356c.013-.012.014-.023.024-.035L448,240Z"></path>
                            </svg>
                            <span class="font-medium">Home</span>
                        </button>
                    </a>
                </li>

                <!-- Add New Member -->
                <li class="rounded-lg transition-colors hover:bg-[#009270]/10">
                    <a href="/member/create" class="block">
                        <button class="flex items-center w-full p-3 space-x-3 rounded-md transition-colors {{ request()->is('member/create') ? 'text-[#009270] bg-[#009270]/10' : 'text-gray-700 dark:text-gray-300 hover:text-[#009270]' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zM12 16c-4.42 0-8 2.69-8 6v2h16v-2c0-3.31-3.58-6-8-6z" />
                            </svg>
                            <span class="font-medium">Add New Member</span>
                        </button>
                    </a>
                </li>

                <!-- Deposit -->
                <li class="rounded-lg transition-colors hover:bg-[#009270]/10">
                    <a href="/transection_profiles/create/Deposit" class="block">
                        <button class="flex items-center w-full p-3 space-x-3 rounded-md transition-colors {{ request()->is('transection_profiles/create') ? 'text-[#009270] bg-[#009270]/10' : 'text-gray-700 dark:text-gray-300 hover:text-[#009270]' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            <span class="font-medium">Deposit</span>
                        </button>
                    </a>
                </li>

                <!-- Withdrawals -->
                <li class="rounded-lg transition-colors hover:bg-[#009270]/10">
                    <a href="/transection_profiles/create/withdrawls" class="block">
                        <button class="flex items-center w-full p-3 space-x-3 rounded-md transition-colors {{ request()->is('transection_profiles/create/withdrawls') ? 'text-[#009270] bg-[#009270]/10' : 'text-gray-700 dark:text-gray-300 hover:text-[#009270]' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18v2H3z" />
                            </svg>
                            <span class="font-medium">Withdrawals</span>
                        </button>
                    </a>
                </li>

                <!-- Member Information -->
                <li class="rounded-lg transition-colors hover:bg-[#009270]/10">
                    <a href="/memberInfo" class="block">
                        <button class="flex items-center w-full p-3 space-x-3 rounded-md transition-colors {{ request()->is('memberInfo') ? 'text-[#009270] bg-[#009270]/10' : 'text-gray-700 dark:text-gray-300 hover:text-[#009270]' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="font-medium">Member Information</span>
                        </button>
                    </a>
                </li>

                <!-- Generate Receipt -->
                <li class="rounded-lg transition-colors hover:bg-[#009270]/10">
                    <a href="/generate-receipt/create" class="block">
                        <button class="flex items-center w-full p-3 space-x-3 rounded-md transition-colors {{ request()->is('generate-receipt/create') ? 'text-[#009270] bg-[#009270]/10' : 'text-gray-700 dark:text-gray-300 hover:text-[#009270]' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="font-medium">Generate Receipt</span>
                        </button>
                    </a>
                </li>

                <!-- Transaction History -->
                <li class="rounded-lg transition-colors hover:bg-[#009270]/10">
                    <a href="/transaction-history" class="block">
                        <button class="flex items-center w-full p-3 space-x-3 rounded-md transition-colors {{ request()->is('transaction-history') ? 'text-[#009270] bg-[#009270]/10' : 'text-gray-700 dark:text-gray-300 hover:text-[#009270]' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <span class="font-medium">Transaction History</span>
                        </button>
                    </a>
                </li>
<hr class="text-[#009270]">
                <!-- Logout -->
                <li class="rounded-lg transition-colors hover:bg-[#009270]/10 mt-6">
                    <a href="#" class="flex items-center p-3 space-x-3 rounded-md text-gray-700 dark:text-gray-300 hover:text-red-600 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span class="font-medium">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const navbarItems = document.querySelectorAll('#navbar li');

    searchInput.addEventListener('input', function() {
        const filter = searchInput.value.toLowerCase();

        navbarItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(filter)) {
                item.style.display = 'flex'; // Show item
            } else {
                item.style.display = 'none'; // Hide item
            }
        });
    });
</script>