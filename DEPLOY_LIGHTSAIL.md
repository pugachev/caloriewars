# Lightsail(Docker) デプロイ手順

対象ブランチ: `caloriewars-lightsail`

## 前提 / 既存環境との共存
Lightsail では既に以下が稼働中:
- `moneybattle_app` … ホストポート **8088**
- `openseat-mysql-1` … ホストポート **3306**

そのため本アプリは **アプリ=8090 / DB=ホスト非公開(コンテナ内通信のみ)** で構成している。

---

## 1. ソース取得
```bash
cd ~
git clone https://github.com/pugachev/caloriewars.git
cd caloriewars
git checkout caloriewars-lightsail
```

## 2. DBダンプを配置（全データを投入）
`最新ikefuku40_caloriewars.sql` をサーバへ転送し、初回インポート用ディレクトリに置く。
MySQLコンテナは初回起動時に `docker/mysql/init/` 内の `*.sql` を自動で取り込む。
```bash
# 例: ローカルから scp で転送後、サーバ上で配置
cp "最新ikefuku40_caloriewars.sql" docker/mysql/init/01_init.sql
```
> ダンプには画面に表示しない項目(確定体重・歩数・歩行時間・歩行距離など)も含め
> 全テーブル・全カラムが入っているため、そのまま全データが移行される。

## 3. 環境設定
```bash
cp .env.lightsail.example .env
# .env を編集: DB_PASSWORD / DB_ROOT_PASSWORD を変更、APP_URL を実IP:8090 に
```

## 4. コンテナ起動
```bash
docker compose -f docker-compose.lightsail.yml up -d --build
```

## 5. 依存関係のインストールと初期化
`vendor/` はリポジトリに含めていない(gitignore)ため、コンテナ内で導入する。
```bash
docker exec -it caloriewars-app composer install --no-dev --optimize-autoloader
docker exec -it caloriewars-app php artisan key:generate
docker exec -it caloriewars-app php artisan config:clear
docker exec -it caloriewars-app php artisan view:clear
```

## 6. 書き込み権限
```bash
docker exec -it caloriewars-app chown -R www-data:www-data storage bootstrap/cache
docker exec -it caloriewars-app chmod -R 775 storage bootstrap/cache
```

## 7. Lightsail ファイアウォール
Lightsail コンソールの「ネットワーキング」で **TCP 8090** を開放する。

## 8. 動作確認
ブラウザで `http://<LightsailのIP>:8090/calorie` を開く。

---

## 9. HTTPS化（moneybattle と同じ方式: ホスト nginx + Let's Encrypt + DuckDNS）
このサーバは **ホストの nginx** が 80/443 を保持し、ドメインごとに
`127.0.0.1:ポート` へリバースプロキシしている（moneybattle/openseat/sobriety と同構成）。
caloriewars も同じ流儀で `caloriewars.duckdns.org → 127.0.0.1:8090` を追加する。

```bash
# (1) DuckDNS で caloriewars サブドメインを作成し、Lightsail の公開IP(18.179.147.7)に向ける
#     （DuckDNSサイトで subdomain=caloriewars を追加 / 既存の更新スクリプトにも追記）
#     反映確認:
dig +short caloriewars.duckdns.org    # 18.179.147.7 が返ればOK

# (2) nginx サイト設定を配置（リポジトリ内のサンプルを使用）
sudo cp /home/ubuntu/caloriewars/docker/nginx/caloriewars.conf /etc/nginx/sites-available/caloriewars
sudo ln -s /etc/nginx/sites-available/caloriewars /etc/nginx/sites-enabled/caloriewars
sudo nginx -t && sudo systemctl reload nginx

# (3) Let's Encrypt 証明書を発行（certbotが443ブロックとリダイレクトを自動追記）
sudo certbot --nginx -d caloriewars.duckdns.org

# (4) .env を https に更新して反映
#     APP_URL=https://caloriewars.duckdns.org
docker exec -it caloriewars-app php artisan config:clear
```
> ※ certbot のHTTP-01チャレンジは nginx(80) が応答するため、(3)実行時点で
>   DuckDNSが正しいIPに解決している必要がある（(1)を先に済ませること）。

## 補足
- **クリップボードの貼り付け機能**（詳細画面→摂取熱量モーダル）は、ブラウザの
  `navigator.clipboard` が **HTTPS もしくは localhost でのみ動作**する。
  上記9でHTTPS化すれば「貼り付け」も問題なく動作する。
- DBを入れ直す場合はボリュームごと削除してから再起動する:
  ```bash
  docker compose -f docker-compose.lightsail.yml down
  docker volume rm caloriewars_caloriewars_db
  docker compose -f docker-compose.lightsail.yml up -d
  ```
