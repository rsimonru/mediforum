{{-- <x-guest-layout>
    @include('auth.locale')
    <div class="container flex items-center justify-center mt-20 py-10">
        <div class="w-full md:w-1/2 xl:w-1/3">
            <div class="flex flex-wrap w-full justify-center">
                <img src="/storage/aytos/{{ $session_townhall->id }}/logo_gran.png" class="h-24">
                <h2 class="uppercase w-full text-center">{{ $session_townhall->name }}</h2>
            </div>
            <form class="card mt-5 p-5 md:p-10" method="POST" action="{{ route('password.update') }}">
                @csrf
                <x-validation-errors class="mb-4" />

                @if (session('status'))
                    <div class="mb-4 font-medium text-sm text-green-600">
                        {{ session('status') }}
                    </div>
                @endif
                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                <div class="mb-5">
                    <label class="label block mb-2" for="email">{{ __('passwords.email') }}</label>
                    <input type="mail" class="form-control" id="email" name="email" placeholder="correo@correo.es" :value="old('email', $request->email)" required autofocus>
                </div>
                <div class="mb-5">
                    <label class="label block mb-2" for="password">{{ __('passwords.password') }}</label>
                    <label class="form-control-addon-within">
                        <input type="password" class="form-control border-none" id="password" name="password" required autocomplete="new-password">
                        <span class="flex items-center pr-4">
                            <button type="button"
                                    class="btn btn-link text-gray-600 dark:text-gray-600 la la-eye text-xl leading-none"
                                    data-toggle="password-visibility">
                            </button>
                        </span>
                    </label>
                </div>
                <div class="mb-5">
                    <label class="label block mb-2" for="password_confirmation">{{ __('passwords.password_confirmation') }}</label>
                    <label class="form-control-addon-within">
                        <input type="password" class="form-control border-none" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                        <span class="flex items-center pr-4">
                            <button type="button"
                                    class="btn btn-link text-gray-600 dark:text-gray-600 la la-eye text-xl leading-none"
                                    data-toggle="password-visibility">
                            </button>
                        </span>
                    </label>
                </div>
                <div class="flex items-center">
                    <button type="submit" class="btn btn_primary ml-auto uppercase">{{ __('passwords.password_save') }}</button>
                </div>
            </form>
        </div>
    </div>

</x-guest-layout> --}}
<x-authentication-layout>
    @include('auth.locale')
    <h1 class="text-3xl text-slate-800 font-bold mb-6">{{ __('passwords.reset_password_subject') }}</h1>
    @if (session('status'))
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ session('status') }}
        </div>
    @endif
    <!-- Form -->
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" value="{{$request->token}}" name="token">
        <div class="space-y-4">
            <div>
                <x-label for="email" value="{{ __('passwords.email') }}" />
                <x-input id="email" skin="input_element" type="email" name="email" value="{{$request->email}}" required autofocus />
            </div>
            <div>
                <x-label for="password" value="{{ __('passwords.password') }}" />
                <x-input id="password" skin="input_element" type="password" name="password" required autocomplete="new-password" />
            </div>
            <div>
                <x-label for="password_confirmation" value="{{ __('passwords.password_confirmation') }}" />
                <x-input id="password_confirmation" skin="input_element" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>
        </div>
        <div class="flex items-center justify-end mt-6">
            <x-button class="ml-3" :noText="true">
                {{ __('passwords.password_save') }}
            </x-button>
        </div>
    </form>
    <x-validation-errors class="mt-4" />
    <script>
        function togglePassword(id)
        {
            password = document.getElementById(id);
            if (password.type === "password") {
                password.type = "text";
            } else {
                password.type = "password";
            }
        }
    </script>
</x-authentication-layout>
