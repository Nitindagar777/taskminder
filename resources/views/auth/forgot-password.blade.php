<x-guest-layout>

    {{-- Card Header --}}
    <div class="auth-card-header">
        <div class="header-icon">
            <i class="fa-solid fa-key"></i>
        </div>
        <h2>Reset Password</h2>
        <p>Enter your email and we'll send you a secure reset link.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <div style="position: relative; margin-top: 6px;">
                <div style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #475569; font-size: 14px; pointer-events: none;">
                    <i class="fa-regular fa-envelope"></i>
                </div>
                <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="your@email.com" style="padding-left: 40px !important;" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button style="width: 100%; justify-content: center; padding: 14px 24px !important; font-size: 15px !important; gap: 8px;">
                <i class="fa-solid fa-paper-plane" style="font-size: 13px;"></i>
                {{ __('Send Reset Link') }}
            </x-primary-button>
        </div>

        {{-- Divider --}}
        <div class="auth-divider"></div>

        {{-- Back to login --}}
        <div style="text-align: center;">
            <p style="font-size: 13px; color: #64748b;">
                Remember your password?
                <a href="{{ route('login') }}" style="color: #3b82f6 !important; font-weight: 600; text-decoration: none !important;">
                    Sign in <i class="fa-solid fa-arrow-right" style="font-size: 10px; margin-left: 2px;"></i>
                </a>
            </p>
        </div>
    </form>

</x-guest-layout>
