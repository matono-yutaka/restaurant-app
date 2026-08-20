<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>現在地から検索</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .shop-card {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<h1>現在地から近くのお店を検索</h1>

<form method="GET" action="{{ route('restaurants.nearby') }}" class="search-box">

    {{-- 検索範囲の選択 --}}
    <select name="range">
        <option value="1" {{ $range == 1 ? 'selected' : '' }}>300m以内</option>
        <option value="2" {{ $range == 2 ? 'selected' : '' }}>500m以内</option>
        <option value="3" {{ $range == 3 ? 'selected' : '' }}>1000m以内</option>
        <option value="4" {{ $range == 4 ? 'selected' : '' }}>2000m以内</option>
        <option value="5" {{ $range == 5 ? 'selected' : '' }}>3000m以内</option>
    </select>

    <button type="button" onclick="getLocation()">現在地から検索</button>
</form>

@if(count($restaurants))
    <h2>検索結果</h2>
    @foreach($restaurants as $shop)
        <div class="shop-card">
            <strong>{{ $shop['name'] }}</strong><br>
            {{ $shop['address'] }}<br>
            <small>{{ $shop['genre']['name'] }}</small>
        </div>
    @endforeach
@elseif(request('lat'))
    <p>近くにお店が見つかりませんでした。</p>
@endif

<div class="pagination">
        {{-- 前へボタン --}}
        @if ($page > 1)
            <a href="{{ route('restaurants.nearby', ['lat' => $lat, 'lng' => $lng, 'range' => $range, 'order' => $order, 'page' => $page - 1]) }}">« 前へ</a>
        @endif

        {{-- 現在のページ番号 --}}
        @if ($restaurants)
        <span>{{ $page }}ページ</span>
        @endif

        {{-- 次へボタン --}}
        @if ($page * 20 < $total)
            <a href="{{ route('restaurants.nearby', ['lat' => $lat, 'lng' => $lng, 'range' => $range, 'order' => $order, 'page' => $page + 1]) }}">次へ »</a>
        @endif
        <span>全{{ $total }}件</span>
</div>

<script>
function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition((position) => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            const range = document.querySelector('select[name="range"]').value;
            const order = new URLSearchParams(window.location.search).get('order') || 4;
            const url = `{{ route('restaurants.nearby') }}?lat=${lat}&lng=${lng}&range=${range}&order=${order}`;
            window.location.href = url;
        });
    } else {
        alert('位置情報が取得できませんでした。');
    }
}
</script>

</body>
</html>
