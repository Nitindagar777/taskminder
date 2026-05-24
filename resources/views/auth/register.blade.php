<x-guest-layout>

    {{-- Card Header --}}
    <div class="auth-card-header">
        <div class="header-icon">
            <i class="fa-solid fa-user-plus"></i>
        </div>
        <h2>Create Account</h2>
        <p>Start organizing your tasks with smart reminders and analytics.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Full Name')" />
            <div style="position: relative; margin-top: 6px;">
                <div style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #475569; font-size: 14px; pointer-events: none;">
                    <i class="fa-regular fa-user"></i>
                </div>
                <x-text-input id="name" class="block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="John Doe" style="padding-left: 40px !important;" />
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email Address')" />
            <div style="position: relative; margin-top: 6px;">
                <div style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #475569; font-size: 14px; pointer-events: none;">
                    <i class="fa-regular fa-envelope"></i>
                </div>
                <x-text-input id="email" class="block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="your@email.com" style="padding-left: 40px !important;" />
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
                                required autocomplete="new-password" placeholder="Min. 8 characters" style="padding-left: 40px !important;" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <div style="position: relative; margin-top: 6px;">
                <div style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #475569; font-size: 14px; pointer-events: none;">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <x-text-input id="password_confirmation" class="block w-full"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" placeholder="Re-enter password" style="padding-left: 40px !important;" />
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- Terms hint --}}
        <div style="margin-top: 20px; padding: 12px 14px; background: rgba(59, 130, 246, 0.04); border: 1px solid rgba(59, 130, 246, 0.08); border-radius: 12px;">
            <p style="font-size: 11px; color: #64748b; line-height: 1.6; margin: 0;">
                <i class="fa-solid fa-circle-info" style="color: #3b82f6; margin-right: 4px;"></i>
                By creating an account, you agree to manage your tasks responsibly. Your data is stored securely with encryption.
            </p>
        </div>

        {{-- Submit Button --}}
        <div class="mt-5">
            <x-primary-button style="width: 100%; justify-content: center; padding: 14px 24px !important; font-size: 15px !important; gap: 8px;">
                <i class="fa-solid fa-rocket" style="font-size: 13px;"></i>
                {{ __('Create Account') }}
            </x-primary-button>
        </div>

        {{-- Divider --}}
        <div class="auth-divider"></div>

        {{-- Login link --}}
        <div style="text-align: center;">
            <p style="font-size: 13px; color: #64748b;">
                Already have an account?
                <a href="{{ route('login') }}" style="color: #3b82f6 !important; font-weight: 600; text-decoration: none !important; transition: color 0.2s;">
                    Sign in <i class="fa-solid fa-arrow-right" style="font-size: 10px; margin-left: 2px;"></i>
                </a>
            </p>
        </div>
    </form>

</x-guest-layout>
