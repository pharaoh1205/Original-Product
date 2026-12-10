<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>アカウント - {{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#dce3f2] text-gray-900 antialiased">
    <div class="min-h-screen flex">
        <!-- 左側サイドバー -->
        <aside class="w-64 shrink-0 bg-[#b4c6e7] min-h-screen p-6 flex flex-col justify-between border-r border-[#9fb5de]">
            <div>
                <!-- プラスアイコン -->
                <div class="flex justify-center mb-12">
                    <a href="{{ route('stores.create') }}" class="w-20 h-20 bg-teal-500 rounded-2xl flex items-center justify-center text-white text-4xl font-bold shadow-md cursor-pointer hover:bg-teal-600 transition">
                        +
                    </a>
                </div>
                <!-- メニュー項目 -->
                <nav class="space-y-6 pr-2">
                    <a href="{{ route('stores.index') }}" class="flex items-center justify-end text-xl text-[#1e3a8a] font-medium hover:text-teal-700 transition">
                        <span>一覧</span>
                        <span class="ml-3">📄</span>
                    </a>
                    <a href="{{ route('map.index') }}" class="flex items-center justify-end text-xl text-[#1e3a8a] font-medium hover:text-teal-700 transition">
                        <span>マップ</span>
                        <span class="ml-3">🗺️</span>
                    </a>
                    <a href="{{ route('show.best100') }}" class="flex items-center justify-end text-xl text-[#1e3a8a] font-medium hover:text-teal-700 transition">
                        <span>百名店</span>
                        <span class="ml-3">📅</span>
                    </a>
                    <a href="{{ route('show.account') }}" class="flex items-center justify-end text-xl text-[#1e3a8a] font-medium hover:text-teal-700 transition">
                        <span>アカウント</span>
                        <span class="ml-3">👤</span>
                    </a>
                </nav>
            </div>
        </aside>

        <!-- 右側メインエリア -->
        <main class="flex-1 p-10 flex flex-col justify-between min-h-screen bg-[#d8e2f3]">
            <!-- アカウント情報カード -->
            <div class="max-w-3xl w-full mt-12 ml-8 bg-[#b8c8e6] rounded-xl p-8">
                <h1 class="text-2xl font-medium text-[#111827] mb-8">アカウント情報</h1>

                <div class="flex items-center gap-8">
                    <span class="text-lg text-[#111827] shrink-0">ユーザーネーム</span>
                    <div class="flex-1 max-w-md bg-white rounded-lg px-4 py-3 text-[#111827]">
                        {{ Auth::user()->username }}
                    </div>
                </div>
            </div>

            <!-- 右下ログアウトボタン -->
            <div class="flex justify-end mt-8">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-[#b8c8e6] hover:bg-[#a5b8dc] text-[#111827] text-lg px-6 py-2.5 rounded-lg transition cursor-pointer">
                        ログアウト
                    </button>
                </form>
            </div>
        </main>
    </div>
</body>

</html>