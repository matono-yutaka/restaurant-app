<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use App\Models\Restaurant;
use App\Helpers\GeoHelper;
use Illuminate\Pagination\LengthAwarePaginator;

class RestaurantController extends Controller
{
    //キーワードとジャンルでAPI検索
    public function index(Request $request)
    {
    //検索条件をリクエストから取得（デフォルトは「渋谷」）
    $keyword = $request->input('keyword', '渋谷');
    $genre = $request->input('genre', '');
    $apiKey = config('services.hotpepper.key');

    //HotPepper APIからジャンル一覧を取得
    $genreResponse = Http::get('https://webservice.recruit.co.jp/hotpepper/genre/v1/', [
        'key' => $apiKey,
        'format' => 'json',
    ]);
    //JSON形式のレスポンスをLaravelで扱える配列に変換し、ジャンル一覧を抽出
    $genres = $genreResponse->json()['results']['genre'] ?? [];

    //ページネーション用の設定
    $page = $request->input('page', 1);
    $count = 10;
    $start = ($page - 1) * $count + 1;//取得開始位置

    //HotPepper APIから店舗情報を取得
    $response = Http::get('https://webservice.recruit.co.jp/hotpepper/gourmet/v1/', [
        'key' => $apiKey,
        'keyword' => $keyword,
        'genre' => $genre,
        'count' => $count,
        'start' => $start,
        'format' => 'json',
    ]);

    //JSONレスポンスをlaravel用に変換
    $data = $response->json();
    //お店と総件数を抽出
    $restaurants = $data['results']['shop'] ?? [];
    $total = $data['results']['results_available'] ?? 0;

    return view('restaurants.index', compact('restaurants', 'keyword', 'genres', 'genre', 'page', 'total'));
    }


    //現在地から近くのお店をAPI検索
    public function nearby(Request $request)
    {
        $lat = $request->input('lat');
        $lng = $request->input('lng');
        $range = $request->input('range', 3); // 1〜5, デフォルト3（1km）
        $order = $request->input('order', 4); // デフォルト4（距離順）

        // 初期化（結果格納用）
        $restaurants = [];
        $page = $request->input('page', 1);
        $start = ($page - 1) * 20 + 1;// 取得開始位置


        // 緯度経度が指定されている場合のみAPIを実行
        if ($lat && $lng) {
            // APIキーとエンドポイントURLを設定
            $apiKey = config('services.hotpepper.key');
            $url = "https://webservice.recruit.co.jp/hotpepper/gourmet/v1/";

            // HotPepper API にリクエストを送信
            $response = Http::get($url, [
                'key' => $apiKey,
                'lat' => $lat,
                'lng' => $lng,
                'range' => $range,
                'count' => 20,
                'start' => $start,
                'format' => 'json',
                'order' => $order//並び順
            ]);

            // JSONレスポンスを配列に変換
            $data = $response->json();
            // 店舗情報と総件数を抽出
            $restaurants = $data['results']['shop'] ?? [];
            $total = $data['results']['results_available'] ?? 0;
        }

        return view('restaurants.nearby', compact('restaurants', 'page', 'total', 'lat', 'lng', 'range', 'order'));
    }


    // DBを使用したAPI検索
    public function nearbyDataBase(Request $request)
    {
        // デフォルト値をセット（GETパラメータが無い場合）
        $lat = $request->input('lat', 35.6207);
        $lng = $request->input('lng', 139.6246);
        $order = $request->input('order', 'distance');// デフォルトは距離順

        // DBから全件取得して距離を計算
        $restaurants = \DB::table('restaurants')->get()->map(function($r) use ($lat, $lng) {
        $r_lat = (float)$r->lat;
        $r_lng = (float)$r->lng;
        $r->distance = GeoHelper::haversineDistance($lat, $lng, $r_lat, $r_lng);

        // 価格帯（例: "1001～1500円"）の最初の数字を抽出して数値化
        if (!empty($r->budget)) {
            preg_match('/\d+/', $r->budget, $matches);
            $r->budget_min = isset($matches[0]) ? (int)$matches[0] : null;
        } else {
            $r->budget_min = null;
        }
            return $r;
        });

        // 並び替え処理（安い順・高い順・距離順）
        switch ($order) {
            case 'budget':
                $restaurants = $restaurants->sortBy('budget_min'); // 最小金額で安い順
                break;
            case 'budget_desc':
                $restaurants = $restaurants->sortByDesc('budget_min');
                break;
            default:
                $restaurants = $restaurants->sortBy('distance'); // 距離が近い順
                break;
        }

        // ページネーション設定、コレクションを使っているため（データを加工しているため）Laravel標準のpaginate()が使えない
        $perPage = 10; // 1ページあたりの件数
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $restaurants->slice(($currentPage - 1) * $perPage, $perPage)->values();
        // ページネータを作成（Bladeの{{ $restaurants->links() }}でページリンクを表示できるようにする）
        $paginated = new LengthAwarePaginator(
            $currentItems,
            $restaurants->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('restaurants.nearby_db', [
        'restaurants' => $paginated,
        'lat' => $lat,
        'lng' => $lng,
        'order' => $order
        ]);
    }


}
