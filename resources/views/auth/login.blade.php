<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-6 p-4 bg-blue-50 text-blue-700 rounded-lg border border-blue-200" :status="session('status')" />

    <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100">
        <!-- Header Section -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-[#009270] rounded-full flex items-center justify-center text-white text-2xl font-bold shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Welcome Back</h2>
            <p class="text-gray-500 mt-2">Sign in to your account to continue</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Username Field -->
            <div>
                <x-input-label for="UserName" :value="__('Username')" class="text-gray-700 font-medium mb-1.5" />
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <x-text-input 
                        id="UserName" 
                        class="block mt-1 w-full bg-gray-50 border-gray-300 text-gray-900 pl-10 py-3 rounded-lg" 
                        type="text" 
                        name="UserName" 
                        :value="old('UserName')" 
                        required 
                        autofocus 
                        autocomplete="username" 
                        placeholder="Enter your username"
                    />
                </div>
                <x-input-error :messages="$errors->get('UserName')" class="mt-2" />
            </div>

            <!-- Password Field -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" class="text-gray-700 font-medium mb-1.5" />
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <x-text-input 
                        id="password" 
                        class="block mt-1 w-full bg-gray-50 border-gray-300 text-gray-900 pl-10 py-3 rounded-lg"
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="current-password" 
                        placeholder="Enter your password"
                    />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
            
            <input type="hidden" name="type" value="user">
            <input type="hidden" name="hello" value="user">

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox"
                        class="rounded border-gray-300 text-[#009270] shadow-sm focus:ring-[#009270]" name="remember">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-[#009270] hover:text-[#007a5e] font-medium transition-colors"
                       href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <!-- Submit Button -->
            <div class="mt-6">
                <x-primary-button class="w-full flex justify-center items-center py-3 bg-[#009270] hover:bg-[#007a5e] text-white font-medium rounded-lg shadow-md transition-colors duration-300">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>

        <!-- Footer -->
        <div class="mt-6 text-center text-sm text-gray-500">
            <p>© {{ date('Y') }} XYZ Kalyan Tahabil. All rights reserved.</p>
        </div>
    </div>
</x-guest-layout>