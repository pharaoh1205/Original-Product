<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Store; // データベースモデルを使う場合
use Illuminate\Support\Facades\Auth; // ログインユーザーを取得する場合  
use Illuminate\Support\Facades\Http;

class StoreController extends Controller
{
    //3つのステータスバーがクリックされた時の表示処理を追加
    public function index(Request $request)
    {
        $status = $request->query('status', 'want');
        $userId = Auth::id();
        $stores = Store::query()
            // ログイン中ユーザーが登録した店舗だけを表示
            ->where('user_id', $userId)
            // ① 条件チェック
            ->when(
                in_array($status, ['want', 'visited', 'best100'], true),
                // ② trueのときに動く処理（$statusを持ち込む）
                function ($query) use ($status) {
                    // ③ $queryに絞り込み条件を追加
                    $query->where('status', $status);
                }
            )
            ->latest()
            ->get();

        return view('stores.index', compact('stores'));
        // stores というフォルダの中にある、index.blade.php (一覧画面)というファイルを表示
    }

    //選択した店舗のステータス（行きたい・行った・百名店など）を更新する処理
    public function updateStatus(Request $request, Store $store)
    {
        if ($store->user_id !== Auth::id()) {
            abort(403);
        }
        $validated = $request->validate([
            'status' => 'required|in:want,visited,best100',
        ]);

        $store->update([
            'status' => $validated['status'],
        ]);

        // 選択した店舗の詳細画面(動的)なのでrouteの第二引数に$storeのようなルートパラメータを入れる
        return redirect()->route('stores.show', $store)->with('success', 'ステータスを変更しました！');
    }

    public function showbest100()
    {
        return view('best100');
    }
    public function showcreate()
    {
        return view('stores.create');
        // stores というフォルダの中にある、create.blade.php (登録画面)というファイルを表示
    }

    public function finalcreate(Request $request)
    {
        $tempPath = $request->query('temp_path');
        $placeId = $request->query('place_id');
        $searchQuery = $request->query('query');

        $imageUrl = null;
        $mapUrl = null;

        if ($tempPath && Storage::disk('s3')->exists($tempPath)) {
            $imageUrl = Storage::disk('s3')->temporaryUrl(
                $tempPath,
                now()->addMinutes(20)
            );
        }

        // 入力キーワード（query）がある場合を軸にGoogleマップURLを生成
        if ($searchQuery) {
            $mapParams = [
                'api'   => '1',
                'query' => $searchQuery,
            ];

            if ($placeId) {
                $mapParams['query_place_id'] = $placeId;
            }

            $mapUrl = 'https://www.google.com/maps/search/?' . http_build_query($mapParams);
        }

        return view('stores.finalcreate', compact(
            'imageUrl',
            'tempPath',
            'mapUrl',
            'placeId',
            'searchQuery'
        ));
    }




    // ❶【非同期】画像が選択された瞬間にS3の tmp フォルダへ一時保存する
    public function uploadImage(Request $request)
    {
        $request->validate([
            'store_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($request->hasFile('store_image')) {
            // ★ S3の 'tmp' ディレクトリに保存する
            $tempPath = $request->file('store_image')->store('tmp', 's3');

            return response()->json([
                'success' => true,
                'temp_path' => $tempPath, // 例: tmp/xxxxxxx.jpg
                'message' => '一時保存しました'
            ]);
        }

        return response()->json(['success' => false, 'message' => 'アップロードに失敗しました'], 400);
    }



    // ❷【本番保存】文字列と一時パスを受け取り、S3でファイルを移動してDBに保存する
    public function store(Request $request)
    {
        // 文字揺れの原因究明
        // \Log::info('store_name check:', ['store_name' => $request->input('store_name')]);

        // 左側の'google_maps_url'はnameの中身
        $request->validate([
            'store_name'      => 'required|string|max:255',
            'temp_path'       => 'nullable|string',
            'memo'            => 'nullable|string', // 追加
            'opening_hours'   => 'nullable|string', // 追加
            'google_maps_url' => 'nullable|string|url',
        ]);

        $tempPath = $request->input('temp_path');
        $finalPath = null;

        if (!empty($tempPath)) {
            if (Storage::disk('s3')->exists($tempPath)) {
                $filename = basename($tempPath);
                $finalPath = 'stores/' . $filename;

                Storage::disk('s3')->move($tempPath, $finalPath);
            } else {
                return back()
                    ->withInput()
                    ->withErrors(['temp_path' => '画像の一時保存データが見つかりませんでした。もう一度やり直してください。']);
            }
        }


        Store::create([
            'user_id'         => Auth::id(),
            'store_name'      => $request->input('store_name'),
            'image_path'      => $finalPath, // 画像なしの場合は null
            'memo'            => $request->input('memo'),          // 追加
            'opening_hours'   => $request->input('opening_hours'), // 追加
            'google_maps_url' => $request->input('google_maps_url'),
            // image_path などの左側（キー）が、データベース（stores テーブル）のカラム名を表している
        ]);

        return redirect()->route('stores.create')->with('success', '情報を正式に登録しました！');
    }

    public function show(Store $store)
    {
        if ($store->user_id !== Auth::id()) {
            abort(403);
        }
        return view('stores.show', compact('store'));
    }

    public function edit(Store $store)
    {
        if ($store->user_id !== Auth::id()) {
            abort(403);
        }
        return view('stores.edit', compact('store'));
    }

    public function destroy(Store $store)
    {
        if ($store->user_id !== Auth::id()) {
            abort(403);
        }

        if (!empty($store->image_path) && Storage::disk('s3')->exists($store->image_path)) {
            //画像削除
            Storage::disk('s3')->delete($store->image_path);
        }
        // DBにあるデータ削除
        $store->delete();

        return redirect()->route('stores.index')->with('success', '店舗を削除しました。');
    }

    //入力検証・S3画像差し替え・DB更新・詳細画面へリダイレクト
    //（❶入力検証・❷S3画像差し替え・❸DB更新・❹詳細画面へリダイレクト）
    public function update(Request $request, Store $store)
    {
        if ($store->user_id !== Auth::id()) {
            abort(403);
        }
        //❶入力検証
        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'google_maps_url' => 'nullable|url|max:2048',
            'opening_hours' => 'nullable|string|max:255',
            'memo' => 'nullable|string|max:5000',
            'image' => 'nullable|image|max:5120',
        ]);
        //DBに更新する箱作成(ますは画像以外を定義)
        $updateData = [
            //$validatedの中から'store_name'をピンポイントで指定
            'store_name' => $validated['store_name'],
            //$validatedの中から'google_maps_url'を指定(以降も同様)
            'google_maps_url' => $validated['google_maps_url'] ?? null,
            'opening_hours' => $validated['opening_hours'] ?? null,
            'memo' => $validated['memo'] ?? null,
        ];

        //❷S3画像差し替え
        if ($request->hasFile('image')) {
            $oldImagePath = $store->image_path;

            //アップロードされた画像を Amazon S3 に保存し、その保存先パスを $newImagePath に入れている
            $newImagePath = $request->file('image')->store('stores', 's3');

            ////DBに更新する箱(画像を定義)
            $updateData['image_path'] = $newImagePath;

            //パス文字列が空（nullや ""）ではないか？かつ、そのパスのファイルが S3 上に実在するか
            if (!empty($oldImagePath) && Storage::disk('s3')->exists($oldImagePath)) {
                Storage::disk('s3')->delete($oldImagePath);
            }
        }
        //❸DB更新
        $store->update($updateData);

        //❹詳細画面へリダイレクト
        return redirect()->route('stores.show', $store);
    }
}
