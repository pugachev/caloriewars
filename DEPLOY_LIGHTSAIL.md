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

## 補足
- **クリップボードの貼り付け機能**（詳細画面→摂取熱量モーダル）は、ブラウザの
  `navigator.clipboard` が **HTTPS もしくは localhost でのみ動作**する。
  IP:8090 の素のHTTPでは「コピー」はフォールバックで動くが「貼り付け」は
  動かない場合があるため、常用するなら **ドメイン+HTTPS(リバースプロキシ/Let's Encrypt)** を推奨。
- DBを入れ直す場合はボリュームごと削除してから再起動する:
  ```bash
  docker compose -f docker-compose.lightsail.yml down
  docker volume rm caloriewars_caloriewars_db
  docker compose -f docker-compose.lightsail.yml up -d
  ```
