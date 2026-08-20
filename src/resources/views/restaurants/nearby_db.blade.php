<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DBから検索</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        .shop-card {
            border: 1px solid #ccc;
            padding-left: 20px;
            margin-bottom: 10px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<h1>DBからお店を検索</h1>

<form method="GET" action="{{ route('restaurants.nearby_db') }}" class="sort-form">
  <input type="hidden" name="lat" value="{{ $lat }}">
  <input type="hidden" name="lng" value="{{ $lng }}">

  <label for="order">並び替え:</label>
  <select name="order" id="order" onchange="this.form.submit()">
      <option value="distance" {{ request('order') == 'distance' ? 'selected' : '' }}>距離が近い順</option>
      <option value="budget" {{ request('order') == 'budget' ? 'selected' : '' }}>価格が安い順</option>
      <option value="budget_desc" {{ request('order') == 'budget_desc' ? 'selected' : '' }}>価格が高い順</option>
  </select>
</form>

@foreach ($restaurants as $r)
    <div class="shop-card">
        <h3>{{ $r->name }}</h3>
        <p>{{ $r->address }}</p>
        <span>距離:{{ round($r->distance, 0) }}m</span>
        <span>　価格:{{$r->budget}}</span>
        <a href="{{ $r->url }}" target="_blank">店舗ページへ</a>
    </div>
@endforeach

<div class="pagination">
    {{ $restaurants->links() }}
</div>

<style>
    svg.w-5.h-5 {
    /*paginateメソッドの矢印の大きさ調整のために追加*/
    width: 30px;
    height: 30px;
    }
</style>

</body>
</html>