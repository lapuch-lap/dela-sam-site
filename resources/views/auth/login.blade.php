<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="login" :value="__('Логин')" class="text-gray-700 font-bold" />
            <x-text-input id="login"
                class="block mt-1 w-full bg-white text-gray-900 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                type="text" name="login" :value="old('login')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('login')" class="mt-2 text-red-500" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Пароль')" class="text-gray-700 font-bold" />
            <x-text-input id="password"
                class="block mt-1 w-full bg-white text-gray-900 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                type="password"
                name="password"
                required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded bg-white border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                    name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Запомнить меня') }}</span>
            </label>
        </div>

   

            <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                <a href="{{ route('register') }}"
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-bold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 hover:text-indigo-600 transition">
                    {{ __('Регистрация') }}
                </a>
                <x-primary-button>
                    {{ __('Авторизоваться') }}
                </x-primary-button>
            </div>
        </div>
    </form>
</x-guest-layout>