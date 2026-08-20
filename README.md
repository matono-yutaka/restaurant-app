restaurant-app

ホットペッパーグルメAPIを利用した店舗検索アプリです。
APIを利用したデータ取得や検索機能の実装について理解を深めるために作成しました。

環境構築

Dockerビルド

1.リポジトリをクローン

git clone https://github.com/matono-yutaka/restaurant-app.git

cd restaurant-app

2.以下のコマンドで Docker コンテナをビルド・起動

docker compose up -d --build

Laravel環境構築

1.docker-compose exec php bash

2.composer install

3.env.example ファイルから.env を作成し、環境変数を変更

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_pass

4.アプリケーションキーの作成

php artisan key:generate

5.マイグレーションの実行

php artisan migrate

6.シーディングの実行

php artisan db:seed

使用技術(実行環境)
・PHP 8.1
・Laravel 8.83.29
・MySQL 8.0.26
・Docker / Docker Compose
・phpMyAdmin

URL
環境開発： http://localhost/
phpMyAdmin： http://localhost:8080/
