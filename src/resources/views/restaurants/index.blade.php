<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>飲食店検索</title>
    <style>
        body { font-family: sans-serif; background: #fafafa; padding: 20px; }
        .search-box { margin-bottom: 20px; }
        .card {
            background: white; border-radius: 10px; padding: 15px;
            margin-bottom: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex; align-items: flex-start;
        }
        img { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; margin-right: 15px; }
    </style>
</head>
<body>
    <h1>飲食店検索（HotPepper API）</h1>

    <form method="GET" action="{{ route('restaurants.index') }}" class="search-box">
        <input type="text" name="keyword" value="{{ $keyword }}" placeholder="キーワードを入力">

        <select name="genre">
        <option value="">ジャンルを選択</option>
        @foreach ($genres as $g)
            <option value="{{ $g['code'] }}" {{ $genre == $g['code'] ? 'selected' : '' }}>
                {{ $g['name'] }}
            </option>
        @endforeach
        </select>

        <button type="submit">検索</button>
    </form>

    @foreach ($restaurants as $r)
        <div class="card">
            <img src="{{ $r['photo']['pc']['l'] ?? 'https://placehold.jp/100x100.png' }}" alt="">
            <div>
                <h3>{{ $r['name'] }}</h3>
                <p>{{ $r['genre']['name'] ?? 'ジャンル不明' }}</p>
                <p>{{ $r['address'] }}</p>
                <a href="{{ $r['urls']['pc'] }}" target="_blank">店舗ページへ</a>
            </div>
        </div>
    @endforeach

    @if (empty($restaurants))
        <p>該当するお店が見つかりませんでした。</p>
    @endif

    <div class="pagination">
        {{-- 前へボタン --}}
        @if ($page > 1)
            <a href="{{ route('restaurants.index', ['keyword' => $keyword, 'page' => $page - 1]) }}">« 前へ</a>
        @endif

        {{-- 現在のページ番号 --}}
        <span>{{ $page }}ページ</span>

        {{-- 次へボタン --}}
        @if ($page * 10 < $total)
            <a href="{{ route('restaurants.index', ['keyword' => $keyword, 'page' => $page + 1]) }}">次へ »</a>
        @endif
        <span>全{{ $total }}件</span>
    </div>

</body>
</html>
