<x-authentication-layout>
    <h1 class="text-3xl text-slate-800 font-bold mb-6">{{ __('passwords.reset_password_subject') }}</h1>
    @if (session('status'))
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ session('status') }}
        </div>
    @endif
    <!-- Form -->
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div>
            <x-label for="email">{{ __('passwords.email') }} <span class="text-rose-500">*</span></x-label>
            <x-input id="email" skin="input_element" type="email" name="email" :value="old('email')" required autofocus />
        </div>
        <div class="flex justify-end mt-6">
            <a class="mr-4" href="{{ url()->previous() }}">{{ __('passwords.back') }}</a>
            <x-button>
                {{ __('passwords.send_email_link') }}
            </x-button>
        </div>
    </form>
    <x-validation-errors class="mt-4" />
</x-authentication-layout>
