<div class="max-w-full mt-2 mb-2">
    <div class="flex items-center justify-start flex-nowrap overflow-x-auto">

        <!-- Education Tab -->
        <a href="{{ url('walfare/education/create') }}"
            class="flex items-center flex-shrink-0 px-5 py-3 space-x-2 transition 
                {{ request()->is('walfare/education/create') 
                    ? 'border-t border-l border-r border-gray-700 font-bold text-green-600 dark:text-green-300 bg-gray-100 dark:bg-gray-800'
                    : 'border-b border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-300' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <circle cx="12" cy="12" r="10" />
                <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" />
            </svg>
            <span>Education</span>
        </a>

        <!-- Development Tab -->
        <a href="{{ url('walfare/development/create') }}"
            class="flex items-center flex-shrink-0 px-5 py-3 space-x-2 transition 
                {{ request()->is('walfare/development/create') 
                    ? 'border-t border-l border-r border-gray-700 font-bold text-green-600 dark:text-green-300 bg-gray-100 dark:bg-gray-800'
                    : 'border-b border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-300' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <rect x="3" y="4" width="10" height="10" rx="2" ry="2" />
                <path d="M16 2v4M8 2v4M3 10h18" />
                <path d="M8 12h3v6H8zM12 16h3v2h-3zM15 14h3v4h-3z" />
            </svg>
            <span>Development</span>
        </a>

        <!-- Poor Fund Tab -->
        <a href="{{ url('walfare/poor-fund/create') }}"
            class="flex items-center flex-shrink-0 px-5 py-3 space-x-2 transition 
                {{ request()->is('walfare/poor-fund/create') 
                    ? 'border-t border-l border-r border-gray-700 font-bold text-green-600 dark:text-green-300 bg-gray-100 dark:bg-gray-800'
                    : 'border-b border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-300' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z" />
            </svg>
            <span>Poor Fund</span>
        </a>

        <!-- Chittagong Temple Fund Tab -->
        <a href="{{ url('walfare/ctg-tample-fund/create') }}"
            class="flex items-center flex-shrink-0 px-5 py-3 space-x-2 transition 
                {{ request()->is('walfare/ctg-tample-fund/create') 
                    ? 'border-t border-l border-r border-gray-700 font-bold text-green-600 dark:text-green-300 bg-gray-100 dark:bg-gray-800'
                    : 'border-b border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:text-green-600 dark:hover:text-green-300' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z" />
            </svg>
            <span>Chittagong Temple Fund</span>
        </a>
    </div>

    <!-- Bottom Border -->
    <div class="border-t border-gray-300 dark:border-gray-600 mt-2"></div>
</div>
