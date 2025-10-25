<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg border border-green-200" :status="session('status')" />

    <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-200 max-w-xl mx-auto">
        <!-- Header Section -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-[#009270] rounded-full flex items-center justify-center text-white text-2xl font-bold shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Admin Portal</h2>
            <p class="text-gray-600 mt-2">Sign in with your credentials</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Username Field -->
            <div>
                <label for="UserName" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input id="UserName" class="block w-full pl-10 pr-3 py-3 bg-gray-50 border border-gray-300 text-gray-800 rounded-lg placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#009270] focus:border-transparent" 
                           type="text" 
                           name="UserName" 
                           :value="old('UserName')" 
                           required 
                           autofocus 
                           autocomplete="username" 
                           placeholder="Enter your username" />
                </div>
                <x-input-error :messages="$errors->get('UserName')" class="mt-2 text-red-600" />
            </div>

            <!-- Password Field -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input id="password" class="block w-full pl-10 pr-3 py-3 bg-gray-50 border border-gray-300 text-gray-800 rounded-lg placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#009270] focus:border-transparent"
                           type="password" 
                           name="password" 
                           required 
                           autocomplete="current-password" 
                           placeholder="Enter your password" />
                </div>
                <x-input-error :messages="$errors->get('casier_password')" class="mt-2 text-red-600" />
            </div>
            
            <input type="hidden" name="type" value="admin">

            <!-- Radio Buttons for Secretary and President -->
            <div class="pt-2">
                <span class="block text-sm font-medium text-gray-700 mb-3">{{ __('Select Role') }}</span>
                <div class="flex space-x-6">
                    <label class="inline-flex items-center">
                        <input type="radio" name="role" value="secretary" id="role-secretary" class="form-radio h-4 w-4 text-[#009270] focus:ring-[#009270] border-gray-400"
                            onclick="togglePasswordFields()" />
                        <span class="ml-2 text-gray-700">{{ __('Secretary') }}</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="role" value="president" id="role-president" class="form-radio h-4 w-4 text-[#009270] focus:ring-[#009270] border-gray-400"
                            onclick="togglePasswordFields()" checked />
                        <span class="ml-2 text-gray-700">{{ __('President') }}</span>
                    </label>
                </div>
            </div>

            <!-- Secretary Password Field -->
            <div class="hidden" id="secretary-password-field">
                <label for="secretary-password" class="block text-sm font-medium text-gray-700 mb-2">Secretary Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input id="secretary-password" class="block w-full pl-10 pr-3 py-3 bg-gray-50 border border-gray-300 text-gray-800 rounded-lg placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#009270] focus:border-transparent" 
                           type="password" 
                           name="secretary_password" 
                           placeholder="Enter secretary password" />
                </div>
            </div>

            <!-- President Password Field -->
            <div id="president-password-field">
                <label for="president-password" class="block text-sm font-medium text-gray-700 mb-2">President Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input id="president-password" class="block w-full pl-10 pr-3 py-3 bg-gray-50 border border-gray-300 text-gray-800 rounded-lg placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#009270] focus:border-transparent" 
                           type="password" 
                           name="president_password" 
                           placeholder="Enter president password" />
                </div>
            </div>

            <!-- Remember Me -->
            <div class="flex items-center pt-2">
                <input id="remember_me" type="checkbox"
                    class="h-4 w-4 text-[#009270] focus:ring-[#009270] border-gray-400 rounded" name="remember">
                <label for="remember_me" class="ml-2 block text-sm text-gray-700">
                    {{ __('Remember me') }}
                </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
                <button type="submit" class="w-full py-3 px-4 bg-[#009270] hover:bg-[#007a5e] text-white font-medium rounded-lg transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#009270]">
                    {{ __('Log in') }}
                </button>
            </div>
        </form>

        <!-- Footer -->
        <div class="mt-6 text-center text-sm text-gray-600">
            <p>© {{ date('Y') }} XYZ Kalyan Tahabil. All rights reserved.</p>
        </div>
    </div>

    <script>
        function togglePasswordFields() {
            const secretaryField = document.getElementById('secretary-password-field');
            const presidentField = document.getElementById('president-password-field');
            const isSecretarySelected = document.getElementById('role-secretary').checked;

            if (isSecretarySelected) {
                secretaryField.classList.remove('hidden');
                presidentField.classList.add('hidden');
            } else {
                presidentField.classList.remove('hidden');
                secretaryField.classList.add('hidden');
            }
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Set president as default selected
            document.getElementById('role-president').checked = true;
            togglePasswordFields();
        });
    </script>
</x-guest-layout>