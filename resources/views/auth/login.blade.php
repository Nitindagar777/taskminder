<x-guest-layout>

    {{-- Card Header --}}
    <div class="auth-card-header">
        <div class="header-icon">
            <i class="fa-solid fa-right-to-bracket"></i>
        </div>
        <h2>Welcome Back</h2>
        <p>Sign in to your workspace and pick up right where you left off.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <div style="position: relative; margin-top: 6px;">
                <div style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #475569; font-size: 14px; pointer-events: none;">
                    <i class="fa-regular fa-envelope"></i>
                </div>
                <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="your@email.com" style="padding-left: 40px !important;" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <div style="position: relative; margin-top: 6px;">
                <div style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #475569; font-size: 14px; pointer-events: none;">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <x-text-input id="password" class="block w-full"
                                type="password"
                                name="password"
                                required autocomplete="current-password" placeholder="••••••••" style="padding-left: 40px !important;" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me & Forgot Password Row -->
        <div class="flex items-center justify-between mt-5">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        {{-- Submit Button --}}
        <div class="mt-6">
            <x-primary-button style="width: 100%; justify-content: center; padding: 14px 24px !important; font-size: 15px !important; gap: 8px;">
                <i class="fa-solid fa-arrow-right-to-bracket" style="font-size: 13px;"></i>
                {{ __('Sign In') }}
            </x-primary-button>
        </div>

        {{-- Divider --}}
        <div class="auth-divider"></div>

        {{-- Register link --}}
        <div style="text-align: center;">
            <p style="font-size: 13px; color: #64748b;">
                Don't have an account?
                <a href="{{ route('register') }}" style="color: #3b82f6 !important; font-weight: 600; text-decoration: none !important; transition: color 0.2s;">
                    Create one free <i class="fa-solid fa-arrow-right" style="font-size: 10px; margin-left: 2px;"></i>
                </a>
            </p>
        </div>
    </form>

</x-guest-layout>
