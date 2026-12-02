<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>店舗編集画面</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-50 min-h-screen flex">

    <!-- 左側サイドバー -->
    <aside class="w-64 shrink-0 bg-blue-100/80 p-6 flex flex-col justify-between border-r border-blue-200">
        <div>
            <!-- プラスアイコン -->
            <div class="flex justify-center mb-12">
                <a href="{{ route('stores.create') }}"
                    class="w-16 h-16 bg-teal-500 rounded-2xl flex items-center justify-center text-white text-3xl font-bold shadow-md cursor-pointer hover:bg-teal-600 transition">
                    +
                </a>
            </div>
            <!-- メニュー項目 -->
            <nav class="space-y-6">
                <a href="{{ route('stores.index') }}" class="flex items-center text-lg text-gray-700 font-medium hover:text-teal-600">
                    <span class="mr-3">📄</span>一覧
                </a>
                <a href="{{ route('map.index') }}" class="flex items-center text-lg text-gray-700 font-medium hover:text-teal-600">
                    <span class="mr-3">🗺️</span>マップ
                </a>
                <a href="{{ route('show.best100') }}" class="flex items-center text-lg text-gray-700 font-medium hover:text-teal-600">
                    <span class="mr-3">📅</span>百名店
                </a>
                <a href="{{ route('show.account') }}" class="flex items-center text-lg text-gray-700 font-medium hover:text-teal-600">
                    <span class="mr-3">👤</span>アカウント
                </a>
            </nav>
        </div>
    </aside>

    <!-- 右側メインコンテンツ enctype=...により画像ファイルも文字と一緒にサーバーへ送信-->
    <main class="flex-1 p-10 flex flex-col justify-center items-center">
        <div class="w-full max-w-4xl">
            <form action="{{ route('stores.update', $store) }}"
                method="POST"
                enctype="multipart/form-data"
                class="max-w-2xl w-full">
                @csrf
                @method('PUT')

                <!-- //バリデーションエラー時「何がエラーになったのか（例：店名が未入力です、URLの形式が正しくありません など）」を画面上部の赤いボックスに箇条書きで表示する -->
                @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- //DBに保存されている画像のパス（$store->image_path）をもとに、編集画面で表示 -->
                <!-- //三項演算子（条件 ? 真のときの値 : 偽のときの値）の形 -->
                @php
                $initialImageUrl = !empty($store->image_path)
                ? Storage::disk('s3')->temporaryUrl($store->image_path, now()->addMinutes(10))
                : null;
                @endphp

                <!-- 写真プレビューエリア + 右下に「変更する」ボタン -->
                <div class="relative w-full h-64 bg-gray-200 border-2 border-dashed border-gray-400 rounded-lg flex items-center justify-center overflow-hidden mb-8 shadow-sm">
                    <img id="preview-image"
                        src="{{ $initialImageUrl ?? '#' }}"
                        alt="{{ $store->store_name }}"
                        class="absolute inset-0 w-full h-full object-cover {{ empty($initialImageUrl) ? 'hidden' : '' }}">

                    <!-- //画像がないときの代替表示（プレースホルダー） -->
                    <div id="placeholder-content"
                        class="flex flex-col items-center text-gray-600 {{ !empty($initialImageUrl) ? 'hidden' : '' }}">
                        <span class="text-xl font-medium">アップしたスクショ写真</span>
                    </div>

                    <label for="edit-image-input"
                        class="absolute right-3 bottom-3 z-10 bg-black/80 hover:bg-black text-white text-xs font-medium px-3.5 py-2 rounded-md shadow-sm transition cursor-pointer">
                        変更する
                    </label>
                    <input type="file"
                        id="edit-image-input"
                        name="image"
                        accept="image/*"
                        class="hidden">
                </div>

                <!-- 基本情報セクション -->
                <div class="mb-8">
                    <div class="flex items-center mb-6">
                        <h3 class="text-xl font-bold text-gray-800 mr-4">基本情報</h3>
                        <div class="flex-1 h-0.5 bg-blue-200"></div>
                    </div>

                    <!-- 店名 -->
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-500 mb-1">店名</label>
                        <input type="text"
                            name="store_name"
                            value="{{ old('store_name', $store->store_name) }}"
                            class="w-full bg-blue-100/60 border border-blue-300 rounded-md p-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    <!-- 経路 -->
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-500 mb-1">経路</label>
                        <input type="text"
                            name="google_maps_url"
                            value="{{ old('google_maps_url', $store->google_maps_url) }}"
                            placeholder="GoogleマップのURLを入力"
                            class="w-full bg-blue-100/60 border border-blue-300 rounded-md p-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    <!-- 営業時間 -->
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-500 mb-1">営業時間</label>
                        <input type="text"
                            name="opening_hours"
                            value="{{ old('opening_hours', $store->opening_hours) }}"
                            class="w-full bg-blue-100/60 border border-blue-300 rounded-md p-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    <!-- URL -->
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-500 mb-1">URL</label>
                        <input type="url"
                            name="url"
                            value="{{ old('url', $store->url) }}"
                            placeholder="https://..."
                            class="w-full bg-blue-100/60 border border-blue-300 rounded-md p-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    <!-- メモ -->
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-500 mb-1">メモ</label>
                        <textarea name="memo"
                            rows="3"
                            class="w-full bg-blue-100/60 border border-blue-300 rounded-md p-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('memo', $store->memo) }}</textarea>
                    </div>
                </div>

                <!-- 右下の「保存する」ボタン -->
                <div class="flex justify-end gap-3">
                    <a href="{{ route('stores.show', $store) }}"
                        class="bg-white hover:bg-gray-100 text-gray-700 border border-gray-300 px-6 py-3 rounded-lg font-medium transition">
                        キャンセル
                    </a>
                    <button type="submit"
                        class="bg-black text-white px-8 py-3 rounded-lg font-bold shadow-md hover:bg-gray-800 transition cursor-pointer">
                        保存する
                    </button>
                </div>
            </form>
        </div>
    </main>


    <!-- 写真選択時のプレビュー表示用JavaScript -->
    <script>
        const editImageInput = document.getElementById('edit-image-input');
        if (editImageInput) {
            editImageInput.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const preview = document.getElementById('preview-image');
                        const placeholder = document.getElementById('placeholder-content');
                        preview.src = e.target.result;
                        preview.classList.remove('hidden');
                        if (placeholder) {
                            placeholder.classList.add('hidden');
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    </script>
</body>

</html>