<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" autocomplete="off" class="ajax-form" novalidate>
        @csrf

        <!-- Dummy hidden fields to prevent browser autofill :begin -->
        <input type="text" name="fakeusernameremembered" style="display:none" autocomplete="off">
        <input type="password" name="fakepasswordremembered" style="display:none" autocomplete="off">
        <!-- Dummy hidden fields to prevent browser autofill :end -->

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" required placeholder="example@mail.com" readonly
                onfocus="this.removeAttribute('readonly');" autocomplete="off" class="mt-1 block w-full" />
            <x-input-error id="input-email-error"></x-input-error>
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" name="password" type="password" required placeholder="Secure password" readonly
                onfocus="this.removeAttribute('readonly');" autocomplete="off" class="mt-1 block w-full" />
            <x-input-error id="input-password-error"></x-input-error>
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="appearance-none outline-none focus:outline-none focus:ring-0 rounded border-snow/50 text-yellow-rose/80 shadow-sm bg-transparent"
                    name="remember">
                <span class="ms-2 text-xs md:text-sm text-snow">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
            <a class="underline text-sm text-snow hover:text-yellow-rose rounded-md focus:outline-none focus:ring-0"
                href="{{ route('password.request') }}">
                {{ __('Forgot your password?') }}
            </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    @push('scripts')
    <script src="{{ asset('assets/js/vendors/form-request/form.js') }}"></script>
    <script src="{{ asset('assets/js/vendors/form-request/formValidation.js') }}"></script>
    <script src="{{ asset('assets/js/auth/login.js') }}"></script>
    @endpush
</x-guest-layout>