<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>店舗詳細画面</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-50 min-h-screen flex">

    <!-- 左側サイドバー（変更なし） -->
    <aside class="w-64 bg-blue-100/80 p-6 flex flex-col justify-between border-r border-blue-200">
        <div>
            <!-- プラスアイコン -->
            <div class="flex justify-center mb-12">
                <a href="{{ route('stores.create') }}" class="w-20 h-20 bg-teal-500 rounded-2xl flex items-center justify-center text-white text-4xl font-bold shadow-md cursor-pointer hover:bg-teal-600 transition">
                    +
                </a>
            </div>  
            <!-- メニュー項目 -->
            <nav class="space-y-6">
                <a href="{{ route('stores.index') }}" class="flex items-center text-lg text-gray-700 font-medium hover:text-teal-600">
                    <span class="mr-3">📄</span>一覧
                </a>
                <a href="#" class="flex items-center text-lg text-gray-700 font-medium hover:text-teal-600">
                    <span class="mr-3">🗺️</span>マップ
                </a>
                <a href="#" class="flex items-center text-lg text-gray-700 font-medium hover:text-teal-600">
                    <span class="mr-3">📅</span>百名店
                </a>
                <a href="#" class="flex items-center text-lg text-gray-700 font-medium hover:text-teal-600">
                    <span class="mr-3">👤</span>アカウント
                </a>
            </nav>
        </div>
    </aside>

    <!-- 右側メインコンテンツ -->
    <main class="flex-1 p-10 flex flex-col items-center">
        <div class="w-full max-w-4xl">

            @php
            $statusLabels = [
                'want' => '行きたいお店',
                'visited' => '行ったお店',
                'best100' => '百名店',
            ];
            $currentStatus = $store->status ?? 'want';
            $currentStatusLabel = $statusLabels[$currentStatus] ?? '行きたいお店';
            @endphp

            <!-- 写真 + 基本情報（右辺を揃えるカラム） と その右隣のアクションボタン -->
            <div class="flex items-start gap-4 mb-8">
                <div class="w-full max-w-2xl">

                    <!-- 写真エリア -->
                    <div class="relative w-full h-72 bg-gray-200 border border-gray-300 rounded-md overflow-hidden shadow-sm mb-8">
                        @if (!empty($store->image_path))
                        <img
                            src="{{ Storage::disk('s3')->temporaryUrl($store->image_path, now()->addMinutes(10)) }}"
                            alt="{{ $store->store_name }}"
                            class="w-full h-full object-cover"
                        >
                        @else
                        <div class="w-full h-full flex items-center justify-center">
                            <span class="text-xl font-medium text-gray-600">アップしたスクショ写真</span>
                        </div>
                        @endif

                        <!-- 写真下部のグラデーション帯 + 左下（店名・ステータス） + 右下（ステータス変更ボタン） -->
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 via-black/40 to-transparent px-5 py-4 flex items-end justify-between gap-4">
                            <div class="text-white min-w-0">
                                <p class="text-xl font-bold truncate drop-shadow">{{ $store->store_name }}</p>
                                <p class="text-sm text-white/95 mt-0.5 drop-shadow">
                                    ステータス：<span>{{ $currentStatusLabel }}</span>
                                </p>
                            </div>

                            <button
                                type="button"
                                id="open-status-modal-btn"
                                data-store-id="{{ $store->id }}"
                                data-store-name="{{ $store->store_name }}"
                                data-current-status="{{ $currentStatus }}"
                                class="bg-black hover:bg-gray-800 text-white text-sm font-medium px-4 py-2 rounded-md shadow-sm transition cursor-pointer shrink-0"
                            >
                                ステータス変更
                            </button>
                        </div>
                    </div>

                    <!-- 基本情報セクション（閲覧専用） -->
                    <div>
                        <div class="flex items-center mb-6">
                            <h3 class="text-xl font-bold text-gray-800 mr-4">基本情報</h3>
                            <div class="flex-1 h-0.5 bg-blue-200"></div>
                        </div>

                        <!-- 店名 -->
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-gray-500 mb-1">店名</label>
                            <div class="w-full bg-blue-100/60 border border-blue-300 rounded-md p-2.5 text-gray-800 min-h-[42px]">
                                {{ $store->store_name }}
                            </div>
                        </div>

                        <!-- 経路 + 入力枠の右側に「マップで開く」 -->
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-gray-500 mb-1">経路</label>
                            <div class="relative flex items-center">
                                <input
                                    type="text"
                                    value="{{ $store->google_maps_url ?? '' }}"
                                    placeholder="GoogleマップのURLが未設定です"
                                    readonly
                                    class="w-full bg-blue-100/60 border border-blue-300 rounded-md py-2.5 pl-2.5 pr-32 text-gray-800 placeholder-gray-500 focus:outline-none"
                                >

                                @if (!empty($store->google_maps_url))
                                <a
                                    href="{{ $store->google_maps_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="absolute right-1.5 bg-black hover:bg-gray-800 text-white text-xs font-medium px-3.5 py-1.5 rounded-md shadow-sm transition"
                                >
                                    マップで開く
                                </a>
                                @else
                                <button
                                    type="button"
                                    disabled
                                    aria-disabled="true"
                                    class="absolute right-1.5 bg-gray-400 text-white text-xs font-medium px-3.5 py-1.5 rounded-md cursor-not-allowed"
                                >
                                    マップで開く
                                </button>
                                @endif
                            </div>
                        </div>

                        <!-- 営業時間 -->
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-gray-500 mb-1">営業時間</label>
                            <div class="w-full bg-blue-100/60 border border-blue-300 rounded-md p-2.5 text-gray-800 min-h-[42px]">
                                {{ $store->opening_hours ?: '未設定' }}
                            </div>
                        </div>

                        <!-- URL -->
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-gray-500 mb-1">URL</label>
                            <div class="w-full bg-blue-100/60 border border-blue-300 rounded-md p-2.5 text-gray-800 break-all min-h-[42px]">
                                @if (!empty($store->url))
                                <a
                                    href="{{ $store->url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="underline text-blue-700 hover:text-blue-900"
                                >
                                    {{ $store->url }}
                                </a>
                                @else
                                未設定
                                @endif
                            </div>
                        </div>

                        <!-- メモ -->
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-gray-500 mb-1">メモ</label>
                            <div class="w-full bg-blue-100/60 border border-blue-300 rounded-md p-2.5 text-gray-800 whitespace-pre-line min-h-[84px]">
                                {{ $store->memo ?: '未設定' }}
                            </div>
                        </div>
                    </div>

                </div>

                <!-- 写真・基本情報欄の右辺の「右側」に配置するボタン -->
                <div class="flex flex-col gap-3 shrink-0">
                    <a
                        href="{{ route('stores.edit', $store) }}"
                        class="bg-slate-800 hover:bg-slate-700 text-white text-sm font-medium px-4 py-2 rounded-md shadow-sm transition text-center"
                    >
                        編集する
                    </a>
                    <button
                        type="button"
                        id="open-delete-modal-btn"
                        class="bg-slate-800 hover:bg-slate-700 text-white text-sm font-medium px-4 py-2 rounded-md shadow-sm transition cursor-pointer text-center"
                    >
                        削除する
                    </button>
                </div>
            </div>

        </div>
    </main>

    <!-- 削除確認モーダル -->
    <div id="delete-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="delete-modal-title">
        <div class="relative w-full max-w-xl bg-gray-200 rounded-md shadow-xl p-8">
            <button
                type="button"
                id="close-delete-modal-btn"
                aria-label="閉じる"
                class="absolute top-4 right-4 w-9 h-9 rounded-full bg-slate-800 hover:bg-slate-900 text-white font-bold flex items-center justify-center transition cursor-pointer"
            >
                ✕
            </button>

            <h3 id="delete-modal-title" class="text-center text-xl font-medium text-gray-900 mb-8 mt-2">
                選択したお店を削除しますか？
            </h3>

            <div class="flex items-center justify-center gap-6">
                <button
                    type="button"
                    id="cancel-delete-btn"
                    class="bg-white hover:bg-gray-50 text-gray-900 text-sm font-medium py-3 px-10 rounded-md shadow-sm transition cursor-pointer"
                >
                    キャンセル
                </button>

                <form action="{{ route('stores.destroy', $store) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="bg-red-300 hover:bg-red-400 text-gray-900 text-sm font-medium py-3 px-10 rounded-md shadow-sm transition cursor-pointer"
                    >
                        削除する
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ステータス変更モーダル -->
    <div id="status-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="status-modal-title">
        <div class="relative w-full max-w-xl bg-gray-200 rounded-md shadow-xl p-8">
            <button
                type="button"
                id="close-status-modal-btn"
                aria-label="閉じる"
                class="absolute top-4 right-4 w-9 h-9 rounded-full bg-slate-700 hover:bg-slate-800 text-white font-bold flex items-center justify-center transition cursor-pointer"
            >
                ✕
            </button>

            <h3 id="status-modal-title" class="text-center text-xl font-medium text-gray-900 mb-2">
                ステータスを変更しますか？
            </h3>
            <p id="status-modal-store-name" class="text-center text-sm text-gray-600 mb-7"></p>

            <form id="status-update-form" method="POST" action="{{ route('stores.updateStatus', $store) }}">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <button
                        type="submit"
                        name="status"
                        value="want"
                        data-status-option="want"
                        class="bg-white hover:bg-gray-50 text-gray-900 text-sm font-medium py-3.5 px-4 rounded-md shadow-sm transition cursor-pointer"
                    >
                        行きたいお店に変更
                    </button>

                    <button
                        type="submit"
                        name="status"
                        value="visited"
                        data-status-option="visited"
                        class="bg-white hover:bg-gray-50 text-gray-900 text-sm font-medium py-3.5 px-4 rounded-md shadow-sm transition cursor-pointer"
                    >
                        行ったお店に変更
                    </button>

                    <button
                        type="submit"
                        name="status"
                        value="best100"
                        data-status-option="best100"
                        class="bg-white hover:bg-gray-50 text-gray-900 text-sm font-medium py-3.5 px-4 rounded-md shadow-sm transition cursor-pointer"
                    >
                        百名店に変更
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function() {
            // 削除モーダル制御
            const deleteModal = document.getElementById('delete-modal');
            const openDeleteBtn = document.getElementById('open-delete-modal-btn');
            const closeDeleteBtn = document.getElementById('close-delete-modal-btn');
            const cancelDeleteBtn = document.getElementById('cancel-delete-btn');

            function openDeleteModal() {
                deleteModal.classList.remove('hidden');
                deleteModal.classList.add('flex');
            }

            function closeDeleteModal() {
                deleteModal.classList.add('hidden');
                deleteModal.classList.remove('flex');
            }

            openDeleteBtn.addEventListener('click', openDeleteModal);
            closeDeleteBtn.addEventListener('click', closeDeleteModal);
            cancelDeleteBtn.addEventListener('click', closeDeleteModal);

            deleteModal.addEventListener('click', function(event) {
                if (event.target === deleteModal) {
                    closeDeleteModal();
                }
            });

            // ステータス変更モーダル制御
            const statusModal = document.getElementById('status-modal');
            const openStatusBtn = document.getElementById('open-status-modal-btn');
            const closeStatusBtn = document.getElementById('close-status-modal-btn');
            const storeNameEl = document.getElementById('status-modal-store-name');
            const optionButtons = statusModal.querySelectorAll('[data-status-option]');

            function openStatusModal() {
                const storeName = openStatusBtn.dataset.storeName || '';
                const currentStatus = openStatusBtn.dataset.currentStatus || 'want';

                storeNameEl.textContent = storeName ? `対象：${storeName}` : '';

                optionButtons.forEach((btn) => {
                    const isCurrent = btn.dataset.statusOption === currentStatus;
                    btn.classList.toggle('ring-2', isCurrent);
                    btn.classList.toggle('ring-blue-600', isCurrent);
                    btn.classList.toggle('font-bold', isCurrent);
                });

                statusModal.classList.remove('hidden');
                statusModal.classList.add('flex');
            }

            function closeStatusModal() {
                statusModal.classList.add('hidden');
                statusModal.classList.remove('flex');
            }

            openStatusBtn.addEventListener('click', openStatusModal);
            closeStatusBtn.addEventListener('click', closeStatusModal);

            statusModal.addEventListener('click', function(event) {
                if (event.target === statusModal) {
                    closeStatusModal();
                }
            });

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    if (!deleteModal.classList.contains('hidden')) {
                        closeDeleteModal();
                    }
                    if (!statusModal.classList.contains('hidden')) {
                        closeStatusModal();
                    }
                }
            });
        })();
    </script>
</body>

</html>