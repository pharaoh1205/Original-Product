<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController; // ★ 追加
use App\Http\Controllers\Auth\RegisteredUserController;       // ★ 追加
use App\Http\Controllers\MapController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\External\GooglemapApiController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\External\OcrController;
use App\Http\Controllers\External\LlmController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ★ 追加：ゲスト（未ログイン）向け：サインアップ・ログイン
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

// ★ 追加：ログイン済み向け：ログアウト＆アプリ機能（既存ルートをグループ内に移動）
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout'); // ★ 追加

    // 一覧画面を表示
    Route::get('/stores', [StoreController::class, 'index'])->name('stores.index');

    // 登録画面を表示
    Route::get('/stores/new', [StoreController::class, 'showcreate'])->name('stores.create');

    // アカウント画面を表示
    Route::get('/account', [AccountController::class, 'showaccount'])->name('show.account');

    // 百名店を表示
    Route::get('/best100', [StoreController::class, 'showbest100'])->name('show.best100');

    Route::get('/stores/new/confirm', [StoreController::class, 'finalcreate'])->name('stores.finalcreate');

    // 1. 非同期で画像を受け取りS3に保存するルート
    Route::post('/stores/upload-image', [StoreController::class, 'uploadImage'])->name('stores.uploadImage');

    // 2. 【追加】最終的なデータ（店舗名と画像パスなど）をデータベースに保存するルート
    Route::post('/stores', [StoreController::class, 'store'])->name('stores.store');

    // MAP画面を表示(MVPに含まれないので一旦後回し)
    Route::get('/map', [MapController::class, 'index'])->name('map.index');

    // Google Place APIで検索しお店の候補を表示
    Route::get('/api/search-places', [GooglemapApiController::class, 'search'])->name('google.search');

    // S３に一時保存した画像をOCR処理し画像内の文字列を取得
    Route::post('/api/ocr', [OcrController::class, 'extractTextFromImage'])->name('ocr.extract');

    // OCR文字列からGemini APIで店名を抽出
    Route::post('/api/extract-store-name', [LlmController::class, 'extractStoreName'])->name('llm.extractStoreName');

    // 店舗のステータス（want / visited / best100）を更新
    Route::patch('/stores/{store}/status', [StoreController::class, 'updateStatus'])->name('stores.updateStatus');

    // 店舗詳細画面を表示
    Route::get('/stores/{store}', [StoreController::class, 'show'])->name('stores.show');

    // 店舗編集画面を表示
    Route::get('/stores/{store}/edit', [StoreController::class, 'edit'])->name('stores.edit');

    // 店舗を削除
    Route::delete('/stores/{store}', [StoreController::class, 'destroy'])->name('stores.destroy');

    //入力検証・S3画像差し替え・DB更新・詳細画面へリダイレクト
    Route::put('/stores/{store}', [StoreController::class, 'update'])->name('stores.update');
});