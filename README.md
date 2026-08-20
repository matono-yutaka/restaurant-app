# restaurant-app

ホットペッパーグルメAPIを利用した店舗検索アプリです。

APIを利用したデータ取得や検索機能の実装について理解を深めるために作成しました。

## 環境構築

### Dockerビルド

1. リポジトリをクローン

```bash
git clone https://github.com/matono-yutaka/restaurant-app.git
cd restaurant-app
```

2. Dockerコンテナをビルド・起動

```bash
docker compose up -d --build
```

### Laravel環境構築

1. PHPコンテナに入る

```bash
docker compose exec php bash
```

2. Composerパッケージをインストール

```bash
composer install
```

3. `.env.example` から `.env` を作成し、環境変数を設定

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass
```

4. アプリケーションキーを作成

```bash
php artisan key:generate
```

5. マイグレーションを実行

```bash
php artisan migrate
```

6. シーディングを実行

```bash
php artisan db:seed
```

## 使用技術（実行環境）

- PHP 8.1
- Laravel 8.83.29
- MySQL 8.0.26
- Docker / Docker Compose
- phpMyAdmin
- ホットペッパーグルメAPI

## URL

- 開発環境：http://localhost/
- phpMyAdmin：http://localhost:8080/
