<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Username ★ email から変更 -->
        <div>
            <x-input-label for="username" :value="__('Username')" /> {{-- ★ email -> username --}}
            <x-text-input id="username" class="block mt-1 w-full" type="text" name="username" :value="old('username')" required autofocus autocomplete="username" /> {{-- ★ id / type="text" / name / old を username に変更 --}}
            <!-- 「エラーメッセージの配列（$messages）を受け取って、中身があればリスト表示し、なければ何も出さない」という条件分岐を中に閉じ込めています。 -->
            <x-input-error :messages="$errors->get('username')" class="mt-2" /> {{-- ★ email -> username --}}
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                type="password"
                name="password"
                required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            {{-- ★ 削除：パスワードリセット画面へのリンク（Route::has('password.request')） --}}

            <a href="{{ route('register') }}"
                class="w-1/3 text-center bg-[#b4c6e7] hover:bg-[#9fb5de] text-[#1e3a8a] font-bold py-2 px-3 rounded-xl transition text-sm">
                新規登録はこちら
            </a>

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>